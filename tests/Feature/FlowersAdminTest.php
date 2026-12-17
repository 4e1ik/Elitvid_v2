<?php

namespace Tests\Feature;

use App\Models\Flower;
use App\Models\FlowerGroup;
use App\Models\Product;
use App\Models\Urn;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PDOException;
use Tests\TestCase;

class FlowersAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function as(string $role): static
    {
        return $this->actingAs(User::factory()->create(['role' => $role]));
    }

    private function form(array $override = []): array
    {
        return array_merge([
            'name' => 'Гортензия голубая',
            'size' => 'высота 60 см',
            'article' => 'CH07848416',
            'active' => 1,
            'image' => UploadedFile::fake()->image('hydrangea.jpg'),
            'flower_group_id' => FlowerGroup::firstOrCreate(['name' => 'Гортензии'])->id,
        ], $override);
    }

    private function storedFlower(): Flower
    {
        $this->as('admin')->post(route('admin_flowers.store'), $this->form());

        return Flower::firstOrFail();
    }

    public function test_manager_creates_flower(): void
    {
        $this->as('manager')->post(route('admin_flowers.store'), $this->form())
            ->assertRedirect(route('admin_flowers.index'));

        $flower = Flower::with('product.images')->firstOrFail();
        $this->assertSame('flower', $flower->product->product_type);
        $this->assertSame('CH07848416', $flower->product->article);
        $this->assertSame('высота 60 см', $flower->size);
        $this->assertNull($flower->price);
        $this->assertSame('Гортензии', $flower->group->name);
        $this->assertCount(1, $flower->product->images);
        Storage::disk('public')->assertExists(str_replace('public/', '', $flower->product->images->first()->image));

        $this->get(route('admin_flowers.index'))->assertOk()->assertSee('Гортензия голубая')->assertSee('Гортензии');
        $this->get(route('admin_flowers.create'))->assertOk()->assertSee('Гортензии');
        $this->get(route('flowers'))->assertSee('Гортензия голубая');
    }

    public function test_update_replaces_photo_and_fields(): void
    {
        $flower = $this->storedFlower();
        $old = $flower->product->images()->first()->image;

        $this->as('manager')->put(route('admin_flowers.update', $flower), $this->form([
            'name' => 'Роза',
            'size' => '',
            'active' => 0,
            'image' => UploadedFile::fake()->image('rose.jpg'),
        ]))->assertRedirect(route('admin_flowers.index'));

        $flower->refresh();
        $this->assertSame('Роза', $flower->product->name);
        $this->assertNull($flower->size);
        $this->assertFalse($flower->product->active);
        $this->assertCount(1, $flower->product->images()->get());
        Storage::disk('public')->assertMissing(str_replace('public/', '', $old));
    }

    public function test_update_without_photo_keeps_photo(): void
    {
        $flower = $this->storedFlower();

        $this->as('manager')->put(route('admin_flowers.update', $flower), $this->form(['image' => null]))
            ->assertSessionHasNoErrors();

        $this->assertCount(1, $flower->product->images()->get());
    }

    public function test_admin_deletes_flower(): void
    {
        $flower = $this->storedFlower();
        $productId = $flower->product_id;

        $this->as('admin')->delete(route('admin_flowers.destroy', $flower))->assertRedirect(route('admin_flowers.index'));

        $this->assertNull(Product::find($productId));
        $this->assertNull(Flower::find($flower->id));
    }

    // Спека 018, FR-005: удаление не зависит от ON DELETE CASCADE у flowers.product_id.
    public function test_admin_deletes_flower_when_product_link_does_not_cascade(): void
    {
        $flower = $this->storedFlower();
        $productId = $flower->product_id;

        Schema::table('flowers', function ($table) {
            $table->dropForeign(['product_id']);
        });
        Schema::table('flowers', function ($table) {
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
        });

        $this->as('admin')->delete(route('admin_flowers.destroy', $flower))
            ->assertRedirect(route('admin_flowers.index'));

        $this->assertNull(Flower::find($flower->id));
        $this->assertNull(Product::find($productId));
    }

    // MariaDB 1615 на проде: подготовленный DELETE из products не выполняется.
    public function test_admin_deletes_flower_when_prepared_product_delete_must_be_reprepared(): void
    {
        $flower = $this->storedFlower();
        $productId = $flower->product_id;

        Product::deleting(function () {
            throw new QueryException(
                'mysql',
                'delete from `products`',
                [],
                new PDOException('SQLSTATE[HY000]: General error: 1615 Prepared statement needs to be re-prepared'),
            );
        });

        try {
            $this->as('admin')->delete(route('admin_flowers.destroy', $flower))
                ->assertRedirect(route('admin_flowers.index'));
        } finally {
            Product::flushEventListeners();
        }

        $this->assertNull(Flower::find($flower->id));
        $this->assertNull(Product::find($productId));
    }

    public function test_guest_and_viewer_and_manager_limits(): void
    {
        $this->get(route('admin_flowers.index'))->assertRedirect(route('login'));
        $this->post(route('admin_flowers.store'), $this->form())->assertRedirect(route('login'));

        $this->as('viewer')->get(route('admin_flowers.index'))->assertOk();
        $this->as('viewer')->post(route('admin_flowers.store'), $this->form())->assertSessionHas('error');
        $this->assertSame(0, Flower::count());

        $flower = $this->storedFlower();
        $this->as('viewer')->put(route('admin_flowers.update', $flower), $this->form(['name' => 'X-viewer']))->assertSessionHas('error');
        $this->as('manager')->delete(route('admin_flowers.destroy', $flower))->assertSessionHas('error');
        $this->assertNotNull(Flower::find($flower->id));
        $this->assertSame('Гортензия голубая', $flower->product->fresh()->name);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->as('admin');

        $this->post(route('admin_flowers.store'), $this->form(['image' => null]))->assertSessionHasErrors('image');
        $this->post(route('admin_flowers.store'), $this->form(['image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]))->assertSessionHasErrors('image');
        $this->post(route('admin_flowers.store'), $this->form(['image' => UploadedFile::fake()->image('big.jpg')->size(11 * 1024)]))->assertSessionHasErrors('image');
        $this->post(route('admin_flowers.store'), $this->form(['name' => str_repeat('a', 256)]))->assertSessionHasErrors('name');
        $this->post(route('admin_flowers.store'), $this->form(['name' => '']))->assertSessionHasErrors('name');
        $this->post(route('admin_flowers.store'), $this->form(['article' => str_repeat('a', 51)]))->assertSessionHasErrors('article');
        $this->post(route('admin_flowers.store'), $this->form(['size' => str_repeat('a', 101)]))->assertSessionHasErrors('size');
        $this->post(route('admin_flowers.store'), $this->form(['flower_group_id' => null]))->assertSessionHasErrors('flower_group_id');
        $this->post(route('admin_flowers.store'), $this->form(['flower_group_id' => 999]))->assertSessionHasErrors('flower_group_id');

        $this->assertSame(0, Flower::count());
    }

    public function test_foreign_id_is_not_found(): void
    {
        $urn = Product::create(['name' => 'TITAN', 'slug' => 'titan', 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $urn->id, 'data' => []]);

        $this->as('admin')->get(route('admin_flowers.edit', ['flower' => 999]))->assertNotFound();
        $this->delete(route('admin_flowers.destroy', ['flower' => 999]))->assertNotFound();
        $this->assertNotNull(Product::find($urn->id));
    }
}

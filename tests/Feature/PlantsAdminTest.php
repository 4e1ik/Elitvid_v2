<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\Product;
use App\Models\Urn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlantsAdminTest extends TestCase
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
            'name' => 'Банановое дерево Real touch 135 см',
            'article' => 'CH07848416',
            'length' => 95,
            'width' => 110,
            'height' => 135,
            'active' => 1,
            'image' => UploadedFile::fake()->image('banana.jpg'),
        ], $override);
    }

    private function storedPlant(): Plant
    {
        $this->as('admin')->post(route('admin_plants.store'), $this->form());

        return Plant::firstOrFail();
    }

    public function test_admin_creates_plant(): void
    {
        $this->as('manager')->post(route('admin_plants.store'), $this->form())
            ->assertRedirect(route('admin_plants.index'));

        $plant = Plant::with('product.images')->firstOrFail();
        $this->assertSame('plant', $plant->product->product_type);
        $this->assertSame('CH07848416', $plant->product->article);
        $this->assertSame([95, 110, 135], [$plant->length, $plant->width, $plant->height]);
        $this->assertNull($plant->price);
        $this->assertCount(1, $plant->product->images);
        Storage::disk('public')->assertExists(str_replace('public/', '', $plant->product->images->first()->image));

        $this->get(route('admin_plants.index'))->assertOk()->assertSee('Банановое дерево');
        $this->get(route('plants'))->assertSee('Банановое дерево');
    }

    public function test_update_replaces_photo_and_fields(): void
    {
        $plant = $this->storedPlant();
        $old = $plant->product->images()->first()->image;

        $this->as('manager')->put(route('admin_plants.update', $plant), $this->form([
            'name' => 'Пальма',
            'height' => 165,
            'active' => 0,
            'image' => UploadedFile::fake()->image('palm.jpg'),
        ]))->assertRedirect(route('admin_plants.index'));

        $plant->refresh();
        $this->assertSame('Пальма', $plant->product->name);
        $this->assertSame(165, $plant->height);
        $this->assertFalse($plant->product->active);
        $this->assertCount(1, $plant->product->images()->get());
        Storage::disk('public')->assertMissing(str_replace('public/', '', $old));
    }

    public function test_update_without_photo_keeps_photo(): void
    {
        $plant = $this->storedPlant();

        $this->as('manager')->put(route('admin_plants.update', $plant), $this->form(['image' => null]))
            ->assertSessionHasNoErrors();

        $this->assertCount(1, $plant->product->images()->get());
    }

    public function test_admin_deletes_plant(): void
    {
        $plant = $this->storedPlant();
        $productId = $plant->product_id;

        $this->as('admin')->delete(route('admin_plants.destroy', $plant))->assertRedirect(route('admin_plants.index'));

        $this->assertNull(Product::find($productId));
        $this->assertNull(Plant::find($plant->id));
    }

    public function test_guest_and_viewer_and_manager_limits(): void
    {
        $this->get(route('admin_plants.index'))->assertRedirect(route('login'));
        $this->post(route('admin_plants.store'), $this->form())->assertRedirect(route('login'));

        $this->as('viewer')->get(route('admin_plants.index'))->assertOk();
        $this->as('viewer')->post(route('admin_plants.store'), $this->form())->assertSessionHas('error');
        $this->assertSame(0, Plant::count());

        $plant = $this->storedPlant();
        $this->as('viewer')->put(route('admin_plants.update', $plant), $this->form(['name' => 'X-viewer']))->assertSessionHas('error');
        $this->as('manager')->delete(route('admin_plants.destroy', $plant))->assertSessionHas('error');
        $this->assertNotNull(Plant::find($plant->id));
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->as('admin');

        $this->post(route('admin_plants.store'), $this->form(['image' => null]))->assertSessionHasErrors('image');
        $this->post(route('admin_plants.store'), $this->form(['image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]))->assertSessionHasErrors('image');
        $this->post(route('admin_plants.store'), $this->form(['image' => UploadedFile::fake()->image('big.jpg')->size(11 * 1024)]))->assertSessionHasErrors('image');
        $this->post(route('admin_plants.store'), $this->form(['name' => str_repeat('a', 256)]))->assertSessionHasErrors('name');
        $this->post(route('admin_plants.store'), $this->form(['name' => '']))->assertSessionHasErrors('name');
        $this->post(route('admin_plants.store'), $this->form(['article' => str_repeat('a', 51)]))->assertSessionHasErrors('article');
        $this->post(route('admin_plants.store'), $this->form(['length' => -1, 'width' => 'abc', 'height' => 10000]))
            ->assertSessionHasErrors(['length', 'width', 'height']);

        $this->assertSame(0, Plant::count());
    }

    public function test_foreign_id_is_not_found(): void
    {
        $urn = Product::create(['name' => 'TITAN', 'slug' => 'titan', 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $urn->id, 'data' => []]);

        $this->as('admin')->get(route('admin_plants.edit', ['plant' => 999]))->assertNotFound();
        $this->delete(route('admin_plants.destroy', ['plant' => 999]))->assertNotFound();
        $this->assertNotNull(Product::find($urn->id));
    }
}

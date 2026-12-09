<?php

namespace Tests\Feature;

use App\Models\Bench;
use App\Models\Blog;
use App\Models\Flower;
use App\Models\FlowerGroup;
use App\Models\Image;
use App\Models\Pot;
use App\Models\Product;
use App\Models\Urn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

// Спека 031: заглушка вместо пропавшего фото, запрет удалить последнее фото, замена фото скамейки.
class ProductWithoutPhotoTest extends TestCase
{
    use RefreshDatabase;

    private const PLACEHOLDER = '/elitvid_assets/redesign/images/no-photo.webp';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @param  list<string>  $files  имена фото; файл кладётся на диск, если имя не начинается с «-» */
    private function product(string $type, string $name, array $files = []): Product
    {
        $slug = strtolower($name);
        $product = Product::create(['name' => $name, 'slug' => $slug, 'product_type' => $type, 'active' => true]);
        match ($type) {
            'bench' => Bench::create(['product_id' => $product->id, 'collection' => 'lines', 'material' => 'бетон', 'data' => []]),
            'pot' => Pot::create(['product_id' => $product->id, 'collection' => 'Square_rectangular', 'material' => 'бетон', 'data' => []]),
            'urn' => Urn::create(['product_id' => $product->id, 'material' => 'бетон', 'data' => []]),
        };
        foreach ($files as $i => $file) {
            $missing = str_starts_with($file, '-');
            $file = ltrim($file, '-');
            if (! $missing) {
                Storage::disk('public')->put("images/$file", 'x');
            }
            $product->images()->create(['image' => "public/images/$file", 'main_image' => $i === 0]);
        }

        return $product;
    }

    private function placeholder(): string
    {
        return asset(self::PLACEHOLDER);
    }

    private function admin(string $role = 'admin'): static
    {
        return $this->actingAs(User::factory()->create(['role' => $role]));
    }

    // US1
    public function test_product_without_any_photo_shows_placeholder(): void
    {
        $this->product('urn', 'BARE');

        $this->get(route('show_urn_product', ['slug' => 'bare']))
            ->assertOk()
            ->assertSee($this->placeholder(), false);
    }

    public function test_missing_file_is_replaced_everywhere(): void
    {
        $this->product('urn', 'LOST', ['-lost.webp']);
        $this->product('urn', 'NEIGHBOUR', ['neighbour.webp']);
        $this->product('pot', 'CUBE', ['-cube.webp']);

        foreach ([
            route('show_urn_product', ['slug' => 'lost']),
            route('show_urn_product', ['slug' => 'neighbour']),
            route('urns'),
            route('square_rectangular_pots'),
        ] as $url) {
            $this->get($url)->assertOk()->assertSee($this->placeholder(), false)
                ->assertDontSee('storage/images/lost.webp', false)
                ->assertDontSee('storage/images/cube.webp', false);
        }
    }

    public function test_gallery_keeps_existing_photos(): void
    {
        $this->product('urn', 'MIX', ['mix-1.webp', '-mix-2.webp']);

        $this->get(route('show_urn_product', ['slug' => 'mix']))
            ->assertOk()
            ->assertSee(asset('storage/images/mix-1.webp'), false)
            ->assertDontSee('storage/images/mix-2.webp', false)
            ->assertSee($this->placeholder(), false);
    }

    public function test_neighbour_without_photo_does_not_break_product_page(): void
    {
        $this->product('bench', 'WITH', ['with.webp']);
        $this->product('bench', 'WITHOUT');

        $this->get(route('show_bench_product', ['collection' => 'lines', 'slug' => 'with']))->assertOk();
        $this->get(route('show_bench_product', ['collection' => 'lines', 'slug' => 'without']))->assertOk();
    }

    public function test_flowers_and_cart_show_placeholder(): void
    {
        $flower = Product::create(['name' => 'Роза', 'slug' => 'roza', 'product_type' => 'flower', 'active' => true]);
        Flower::create(['product_id' => $flower->id, 'size' => '50 см', 'flower_group_id' => FlowerGroup::create(['name' => 'Группа'])->id]);
        $flower->images()->create(['image' => 'public/images/-roza.webp', 'main_image' => true]);
        $urn = $this->product('urn', 'CARTED', ['-carted.webp']);

        $this->get(route('flowers'))->assertOk()->assertSee($this->placeholder(), false);
        $this->withSession(['cart' => [$urn->id => 1]])->get(route('cart.show'))
            ->assertOk()->assertSee($this->placeholder(), false);
    }

    public function test_share_preview_of_product_without_photo_is_home_photo(): void
    {
        $this->product('urn', 'LOST', ['-lost.webp']);

        $this->get(route('show_urn_product', ['slug' => 'lost']))
            ->assertSee('<meta property="og:image" content="'.asset('/elitvid_assets/redesign/images/hero.webp').'">', false);
    }

    // US2
    public function test_last_product_photo_cannot_be_deleted(): void
    {
        $urn = $this->product('urn', 'ONE', ['one.webp']);
        $image = $urn->images->first();

        $this->admin()->from(route('products.edit', $urn))->delete(route('images.destroy', $image))
            ->assertRedirect(route('products.edit', $urn))
            ->assertSessionHasErrors('image');

        $this->assertModelExists($image);
        Storage::disk('public')->assertExists('images/one.webp');
    }

    public function test_one_of_two_photos_can_be_deleted(): void
    {
        $urn = $this->product('urn', 'TWO', ['two-1.webp', 'two-2.webp']);
        $image = $urn->images->last();

        $this->admin()->delete(route('images.destroy', $image))->assertSessionHasNoErrors();

        $this->assertModelMissing($image);
    }

    public function test_last_photo_of_blog_can_still_be_deleted(): void
    {
        $blog = Blog::create(['title' => 'Статья', 'slug' => 'statya', 'content' => '', 'active' => 1]);
        $image = $blog->images()->create(['image' => 'public/images/blog.webp', 'main_image' => true]);

        $this->admin()->delete(route('images.destroy', $image))->assertSessionHasNoErrors();

        $this->assertModelMissing($image);
    }

    public function test_viewer_cannot_delete_photo(): void
    {
        $urn = $this->product('urn', 'TWO', ['two-1.webp', 'two-2.webp']);
        $image = $urn->images->last();

        $this->admin('viewer')->delete(route('images.destroy', $image));

        $this->assertModelExists($image);
    }

    // US3
    private function updateBench(Product $bench, array $files): TestResponse
    {
        return $this->admin()->from(route('products.edit', $bench))->put(route('products.update', $bench), [
            'name' => $bench->name,
            'product_type' => 'bench',
            'material' => 'бетон',
            'collection' => 'lines',
            'image' => $files,
        ]);
    }

    public function test_new_bench_photo_replaces_old_one(): void
    {
        $bench = $this->product('bench', 'SKAMYA', ['old.webp']);

        $this->updateBench($bench, [UploadedFile::fake()->image('new.jpg')])->assertSessionHasNoErrors();

        $images = $bench->fresh()->images;
        $this->assertCount(1, $images);
        $this->assertNotSame('public/images/old.webp', $images->first()->image);
        $this->assertTrue((bool) $images->first()->main_image);
        Storage::disk('public')->assertMissing('images/old.webp');
    }

    public function test_two_new_bench_photos_are_rejected(): void
    {
        $bench = $this->product('bench', 'SKAMYA', ['old.webp']);

        $this->updateBench($bench, [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')])
            ->assertSessionHasErrors('image');

        $this->assertSame(['public/images/old.webp'], $bench->fresh()->images->pluck('image')->all());
    }

    public function test_pot_photos_are_added(): void
    {
        $pot = $this->product('pot', 'CUBE', ['cube.webp']);

        $this->admin()->put(route('products.update', $pot), [
            'name' => 'CUBE', 'product_type' => 'pot', 'material' => 'бетон', 'collection' => 'Square_rectangular',
            'image' => [UploadedFile::fake()->image('new.jpg')],
        ])->assertSessionHasNoErrors();

        $this->assertCount(2, $pot->fresh()->images);
        $this->assertInstanceOf(Image::class, $pot->fresh()->mainImage());
    }
}

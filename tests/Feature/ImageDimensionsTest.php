<?php

namespace Tests\Feature;

use App\Models\Bench;
use App\Models\Product;
use App\Models\Urn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Спека 032: у картинок карточек товаров и списков форм есть width/height, чтобы вёрстка не сдвигалась.
class ImageDimensionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @param  array{0:int,1:int}|string|null  $photo  размеры настоящей картинки, 'broken' — файл не картинка, null — файла нет */
    private function product(string $type, string $name, array|string|null $photo): Product
    {
        $product = Product::create(['name' => $name, 'slug' => strtolower($name), 'product_type' => $type, 'active' => true]);
        match ($type) {
            'bench' => Bench::create(['product_id' => $product->id, 'collection' => 'lines', 'material' => 'бетон', 'data' => []]),
            'urn' => Urn::create(['product_id' => $product->id, 'material' => 'бетон', 'data' => []]),
        };
        $file = "images/$name.webp";
        if (is_array($photo)) {
            Storage::disk('public')->put($file, UploadedFile::fake()->image("$name.webp", ...$photo)->getContent());
        } elseif ($photo === 'broken') {
            Storage::disk('public')->put($file, 'x');
        }
        $product->images()->create(['image' => "public/$file", 'main_image' => true]);

        return $product;
    }

    private function assertImg(string $html, string $marker, int $width, int $height): void
    {
        $this->assertMatchesRegularExpression('~<img\b(?=[^>]*'.$marker.')(?=[^>]*width="'.$width.'")(?=[^>]*height="'.$height.'")[^>]*>~', $html);
    }

    public function test_main_photo_has_size_of_its_file(): void
    {
        $this->product('urn', 'wide', [640, 480]);

        $html = $this->get(route('show_urn_product', ['slug' => 'wide']))->assertOk()->getContent();

        $this->assertImg($html, 'id="first_image"', 640, 480);
    }

    public function test_missing_or_broken_file_gets_placeholder_size(): void
    {
        $this->product('urn', 'lost', null);
        $this->product('urn', 'broken', 'broken');

        foreach (['lost', 'broken'] as $slug) {
            $html = $this->get(route('show_urn_product', ['slug' => $slug]))->assertOk()->getContent();
            $this->assertImg($html, 'id="first_image"', 800, 600);
        }
    }

    public function test_other_forms_have_size_of_their_files(): void
    {
        $this->product('bench', 'main', [600, 500]);
        $this->product('bench', 'neighbour', [500, 260]);

        $html = $this->get(route('show_bench_product', ['collection' => 'lines', 'slug' => 'main']))->assertOk()->getContent();

        $this->assertImg($html, 'neighbour\.webp', 500, 260);
    }

    public function test_colour_and_texture_swatches_have_sizes(): void
    {
        $this->product('urn', 'swatch', [600, 500]);

        $html = $this->get(route('show_urn_product', ['slug' => 'swatch']))->assertOk()->getContent();

        $this->assertImg($html, 'colors/black_color\.webp', 48, 48);
        $this->assertImg($html, 'textures/texture-marble\.webp', 240, 120);
        $this->assertImg($html, 'textures/texture-porous\.webp', 120, 60);
    }

    public function test_form_and_collection_photos_have_sizes(): void
    {
        $this->assertImg($this->get(route('pots'))->assertOk()->getContent(), 'forms/circle_pot\.webp', 420, 340);
        $this->assertImg($this->get(route('benches'))->assertOk()->getContent(), 'main_lines\.webp', 500, 260);
    }
}

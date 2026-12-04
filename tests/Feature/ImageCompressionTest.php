<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Tests\TestCase;

class ImageCompressionTest extends TestCase
{
    use RefreshDatabase;

    private function product(string $name = 'TITAN'): Product
    {
        return Product::create(['name' => $name, 'slug' => strtolower($name), 'product_type' => 'urn', 'active' => true]);
    }

    private function dimensions(string $path): array
    {
        return array_slice(getimagesize(Storage::disk('public')->path($path)), 0, 2);
    }

    public function test_upload_scales_down_to_1920_and_keeps_small_size(): void
    {
        Storage::fake('public');
        $product = $this->product();

        app(ImageService::class)->save([
            UploadedFile::fake()->image('big.jpg', 2400, 1600),
            UploadedFile::fake()->image('small.jpg', 800, 600),
        ], $product);

        $paths = $product->images()->orderBy('id')->pluck('image')->map(fn ($p) => str_replace('public/', '', $p));
        $this->assertSame(['images/big.webp', 'images/small.webp'], $paths->all());
        $this->assertSame([1920, 1280], $this->dimensions('images/big.webp'));
        $this->assertSame([800, 600], $this->dimensions('images/small.webp'));
    }

    public function test_command_compresses_existing_files_in_place(): void
    {
        Storage::fake('public');
        $disk = Storage::disk('public');
        // шум, растянутый до 2400×1600: сжимается как фото, а не как заливка
        $noisy = ImageManager::gd()->create(240, 160);
        for ($x = 0; $x < 240; $x++) {
            for ($y = 0; $y < 160; $y++) {
                $noisy->drawPixel($x, $y, sprintf('#%06x', random_int(0, 0xFFFFFF)));
            }
        }
        $noisy->resize(2400, 1600);
        $disk->put('images/old.webp', (string) $noisy->toWebp(100));
        unset($noisy); // в полном наборе PHPUnit лимит памяти 128 МБ
        $before = $disk->size('images/old.webp');
        $image = $this->product()->images()->create(['image' => 'public/images/old.webp']);
        $this->product('BOWL')->images()->create(['image' => 'public/images/missing.webp']);

        $this->artisan('images:compress')
            ->expectsOutputToContain('images/missing.webp')
            ->assertSuccessful();

        $this->assertSame([1920, 1280], $this->dimensions('images/old.webp'));
        $this->assertLessThan($before, $disk->size('images/old.webp'));
        $this->assertSame('public/images/old.webp', $image->fresh()->image);

        $once = $disk->get('images/old.webp');
        $this->artisan('images:compress')->assertSuccessful();
        $this->assertSame($once, $disk->get('images/old.webp'));
    }
}

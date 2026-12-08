<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

// Спека 034: библиотека слайдера грузится только на страницах со слайдером; фото плиток направлений ужаты.
class SwiperAssetsTest extends TestCase
{
    use RefreshDatabase;

    private const ASSETS = ['swiper-bundle.min.css', 'swiper-bundle.min.js', 'sliders/main_slider.js'];

    private const TILES = ['beds', 'pots', 'flowers', 'plants', 'benches', 'rotunda', 'parklets', 'pillars', 'gazebo', 'urns'];

    public function test_page_without_slider_does_not_load_swiper(): void
    {
        $html = $this->get(route('directions'))->assertOk()->getContent();

        foreach (self::ASSETS as $asset) {
            $this->assertStringNotContainsString($asset, $html);
        }
    }

    public function test_page_with_slider_loads_swiper_once(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (self::ASSETS as $asset) {
            $this->assertSame(1, substr_count($html, $asset), $asset);
        }
    }

    public function test_every_view_with_slider_includes_swiper_assets(): void
    {
        foreach (File::allFiles(resource_path('views')) as $file) {
            $view = $file->getContents();
            if (preg_match('/class="[^"]*\bswiper\b/', $view)) {
                $this->assertStringContainsString("@include('includes.elitvid.swiper')", $view, $file->getRelativePathname());
            }
        }
    }

    public function test_direction_tiles_are_not_wider_than_800px(): void
    {
        foreach (self::TILES as $tile) {
            [$width] = getimagesize(public_path("elitvid_assets/redesign/images/$tile.webp"));
            $this->assertLessThanOrEqual(800, $width, $tile);
        }
    }
}

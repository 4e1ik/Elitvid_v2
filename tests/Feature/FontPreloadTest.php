<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 033: шрифты плашки cookies, шапки и заголовка первого экрана грузятся вместе с CSS — без сдвига при подмене.
class FontPreloadTest extends TestCase
{
    use RefreshDatabase;

    private const FONTS = ['Montserrat-Regular.woff2', 'Montserrat-Medium.woff2', 'Montserrat-Light-cyrillic.woff2'];

    public function test_layout_preloads_fonts(): void
    {
        foreach (['/', '/cart'] as $path) {
            $response = $this->get($path)->assertOk();
            foreach (self::FONTS as $font) {
                $response->assertSee('<link rel="preload" href="'.asset("/elitvid_assets/newDesign/newDesign/fonts/$font").'" as="font" type="font/woff2" crossorigin>', false);
                $this->assertFileExists(public_path("elitvid_assets/newDesign/newDesign/fonts/$font"));
            }
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\StaticPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectionTileLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_tile_and_footer_use_the_current_static_page_slug(): void
    {
        $page = StaticPage::create([
            'title' => 'Парклеты',
            'menu_name' => 'Парклеты, навесы',
            'slug' => 'parklety',
            'active' => true,
        ]);
        $page->forceFill(['tile_key' => 'kamennye-navesy-i-parklety'])->save();

        $url = route('static_page', ['slug' => 'parklety']);
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertGreaterThanOrEqual(3, substr_count($html, 'href="'.$url.'"'));
        $this->assertStringNotContainsString('kamennye-navesy-i-parklety', $html);
    }

    public function test_any_admin_static_page_is_linked_by_its_slug(): void
    {
        StaticPage::create([
            'title' => 'Навесы и беседки',
            'slug' => 'navesy-i-besedki',
            'active' => true,
        ]);
        StaticPage::create([
            'title' => 'Скрытая',
            'slug' => 'skrytaya',
            'active' => false,
        ]);

        $url = route('static_page', ['slug' => 'navesy-i-besedki']);
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertGreaterThanOrEqual(3, substr_count($html, 'href="'.$url.'"'));
        $this->assertStringNotContainsString('/napravleniya/skrytaya', $html);
    }
}

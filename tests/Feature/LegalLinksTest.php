<?php

namespace Tests\Feature;

use App\Models\StaticPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Страницы политик и ссылки на них (спека 041, US3).
 */
class LegalLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_links_both_policies_and_banner_links_cookie_policy(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $privacy = route('static_page', ['slug' => config('legal.privacy')]);
        $cookies = route('static_page', ['slug' => config('legal.cookies')]);

        preg_match('/<footer.*<\/footer>/s', $html, $footer);
        $this->assertSame(2, substr_count($footer[0], 'href="'.$privacy.'"'), 'обе версии подвала');
        $this->assertSame(2, substr_count($footer[0], 'href="'.$cookies.'"'), 'обе версии подвала');

        preg_match('/<div class="cookie-consent".*?<\/div>\s*<\/div>/s', $html, $banner);
        $this->assertStringContainsString('href="'.$cookies.'"', $banner[0]);
    }

    public function test_static_page_without_main_image_opens(): void
    {
        StaticPage::create([
            'title' => 'Политика обработки персональных данных',
            'slug' => config('legal.privacy'),
            'content' => '<p>Оператор — ООО</p>',
            'active' => true,
        ]);

        $this->get(route('static_page', ['slug' => config('legal.privacy')]))
            ->assertOk()
            ->assertSee('Оператор — ООО', false);
    }

    public function test_policy_pages_do_not_appear_in_direction_tiles(): void
    {
        StaticPage::create(['title' => 'Политика', 'menu_name' => 'Политика ПД', 'slug' => config('legal.privacy'), 'active' => true]);

        $this->get('/')->assertOk()->assertDontSee('Политика ПД');
    }

    public function test_footer_has_cookie_settings_button(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match('/<footer.*<\/footer>/s', $html, $footer);
        $this->assertSame(2, preg_match_all('/<button[^>]*data-cookie-settings[^>]*>\s*Настройки cookie\s*<\/button>/u', $footer[0]), 'обе версии подвала');
    }
}

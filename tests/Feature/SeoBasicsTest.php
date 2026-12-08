<?php

namespace Tests\Feature;

use App\Models\Bench;
use App\Models\Pot;
use App\Models\Product;
use App\Models\StaticPage;
use App\Models\Urn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 029: 404 вместо 500, canonical по умолчанию, alt фото товара.
class SeoBasicsTest extends TestCase
{
    use RefreshDatabase;

    private function staticPage(string $slug, bool $active = true): StaticPage
    {
        $page = StaticPage::create(['title' => 'Ротонды', 'slug' => $slug, 'menu_name' => 'Ротонды', 'content' => '', 'active' => $active]);
        $page->images()->create(['image' => "public/images/$slug.webp", 'main_image' => true]);

        return $page;
    }

    private function product(string $type, string $name, string $slug, ?string $description = null): Product
    {
        $product = Product::create(['name' => $name, 'slug' => $slug, 'product_type' => $type, 'active' => true]);
        match ($type) {
            'bench' => Bench::create(['product_id' => $product->id, 'collection' => 'lines', 'material' => 'бетон', 'data' => []]),
            'pot' => Pot::create(['product_id' => $product->id, 'collection' => 'Square_rectangular', 'material' => 'бетон', 'data' => []]),
            'urn' => Urn::create(['product_id' => $product->id, 'material' => 'бетон', 'data' => []]),
        };
        $product->images()->create(['image' => "public/images/$slug.webp", 'description_image' => $description, 'main_image' => true]);

        return $product;
    }

    /** @return list<string> */
    private function canonicals(string $html): array
    {
        preg_match_all('/<link rel="canonical" href="([^"]*)"/', $html, $m);

        return $m[1];
    }

    // US1
    public function test_missing_static_page_is_404_without_exception_text(): void
    {
        $this->get('/napravleniya/nesushhestvuet')
            ->assertNotFound()
            ->assertDontSee('Call to a member function');
    }

    public function test_inactive_static_page_is_404(): void
    {
        $this->staticPage('rotondy', false);

        $this->get('/napravleniya/rotondy')->assertNotFound();
    }

    public function test_active_static_page_opens(): void
    {
        $this->staticPage('rotondy');

        $this->get('/napravleniya/rotondy')->assertOk();
    }

    // US2
    public function test_public_pages_have_one_canonical_without_query(): void
    {
        $this->staticPage('rotondy');

        foreach (['/', '/blog', '/napravleniya/kashpo/kvadratnye-i-pryamougolnye', '/napravleniya/rotondy'] as $path) {
            $html = $this->get("$path?utm_source=x&foo=1")->assertOk()->getContent();
            $this->assertSame([url($path)], $this->canonicals($html), $path);
        }
    }

    public function test_canonical_keeps_page_number(): void
    {
        $html = $this->get('/napravleniya/kashpo/kvadratnye-i-pryamougolnye?page=2&utm_source=x')->getContent();

        $this->assertSame([url('/napravleniya/kashpo/kvadratnye-i-pryamougolnye').'?page=2'], $this->canonicals($html));
    }

    public function test_product_card_keeps_its_single_canonical(): void
    {
        $this->product('urn', 'TITAN', 'titan');

        $html = $this->get(route('show_urn_product', ['slug' => 'titan']).'?utm_source=x')->assertOk()->getContent();

        $this->assertSame([route('show_urn_product', ['slug' => 'titan'])], $this->canonicals($html));
    }

    public function test_not_found_page_has_no_canonical(): void
    {
        $html = $this->get('/napravleniya/nesushhestvuet')->getContent();

        $this->assertSame([], $this->canonicals($html));
    }

    // US3
    public function test_product_photo_without_description_uses_product_name(): void
    {
        $this->product('bench', 'SK LINES 1', 'sk-lines-1');
        $this->product('pot', 'CUBE', 'cube');
        $this->product('urn', 'TITAN', 'titan');

        $pages = [
            route('show_bench_product', ['collection' => 'lines', 'slug' => 'sk-lines-1']) => 'SK LINES 1',
            route('show_pot_product', ['collection' => 'kvadratnye-i-pryamougolnye', 'slug' => 'cube']) => 'CUBE',
            route('show_urn_product', ['slug' => 'titan']) => 'TITAN',
            route('urns') => 'TITAN',
            route('square_rectangular_pots') => 'CUBE',
        ];
        foreach ($pages as $url => $name) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString("alt=\"$name\"", $html, $url);
        }
    }

    public function test_photo_description_wins_over_name(): void
    {
        $this->product('urn', 'TITAN', 'titan', 'Урна Титан у входа');

        $this->get(route('show_urn_product', ['slug' => 'titan']))
            ->assertSee('alt="Урна Титан у входа"', false)
            ->assertDontSee('alt="TITAN"', false);
    }

    public function test_name_in_alt_is_escaped(): void
    {
        $this->product('urn', 'TITAN "X"<b>', 'titan');

        $this->get(route('show_urn_product', ['slug' => 'titan']))
            ->assertSee('alt="TITAN &quot;X&quot;&lt;b&gt;"', false)
            ->assertDontSee('alt="TITAN "X"<b>"', false);
    }
}

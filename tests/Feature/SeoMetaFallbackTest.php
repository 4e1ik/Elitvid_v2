<?php

namespace Tests\Feature;

use App\Models\Bench;
use App\Models\PageContent;
use App\Models\Pot;
use App\Models\Product;
use App\Models\Urn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 036: свои title и description у страниц без заполненных мета.
class SeoMetaFallbackTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: string, 1: string} title и description страницы */
    private function meta(string $url): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        preg_match('#<title>(.*?)</title>#s', $html, $t);
        preg_match('#<meta name="description" content="([^"]*)">#', $html, $d);

        return [html_entity_decode($t[1]), html_entity_decode($d[1])];
    }

    /** @return array<string, string> вид товара → адрес карточки */
    private function cards(?string $metaTitle, ?string $metaDescription): array
    {
        $make = fn (string $name, string $type) => Product::create([
            'name' => $name, 'slug' => strtolower($name), 'product_type' => $type, 'active' => true,
            'meta_title' => $metaTitle, 'meta_description' => $metaDescription,
        ]);
        Urn::create(['product_id' => $make('MONRO', 'urn')->id, 'material' => 'бетон', 'data' => []]);
        Pot::create(['product_id' => $make('KUB', 'pot')->id, 'collection' => 'Square_rectangular', 'material' => 'бетон', 'data' => []]);
        Bench::create(['product_id' => $make('LINE', 'bench')->id, 'collection' => 'lines', 'material' => 'бетон', 'data' => []]);

        return [
            'Урна MONRO' => route('show_urn_product', ['slug' => 'monro']),
            'Кашпо KUB' => route('show_pot_product', ['collection' => 'kvadratnye-i-pryamougolnye', 'slug' => 'kub']),
            'Скамья LINE' => route('show_bench_product', ['collection' => 'lines', 'slug' => 'line']),
        ];
    }

    public function test_cards_without_meta_use_product_name(): void
    {
        foreach ($this->cards(null, '  ') as $name => $url) {
            $this->assertSame([
                "$name из полистоуна — Elitvid",
                "$name из полистоуна от производителя Elitvid. Размеры, фактуры и цвета — на странице товара.",
            ], $this->meta($url), $url);
        }
    }

    public function test_cards_with_meta_use_admin_text(): void
    {
        foreach ($this->cards('Свой title', 'Свой description') as $url) {
            $this->assertSame(['Свой title', 'Свой description'], $this->meta($url), $url);
        }
    }

    /** @return array<string, string> адрес → page в page_contents */
    private function sections(): array
    {
        return [
            '/napravleniya/urny' => 'urns',
            '/napravleniya/rasteniya' => 'plants',
            '/napravleniya/cvety' => 'flowers',
            '/napravleniya/sbornye-klumby' => 'flowerbeds',
        ];
    }

    public function test_sections_without_meta_use_h1(): void
    {
        $h1 = ['urns' => 'Урны из полистоуна', 'plants' => 'Растения', 'flowers' => 'Цветы', 'flowerbeds' => 'Сборные клумбы'];
        foreach ($this->sections() as $url => $page) {
            PageContent::updateOrCreate(['page' => $page], ['meta_title' => '', 'meta_description' => null]);
            $this->assertSame([
                "$h1[$page] — Elitvid",
                "$h1[$page] в каталоге Elitvid: фото, описание и заявка на сайте.",
            ], $this->meta($url), $url);
        }
    }

    public function test_sections_with_meta_use_admin_text(): void
    {
        foreach ($this->sections() as $url => $page) {
            PageContent::updateOrCreate(['page' => $page], ['meta_title' => "T $page", 'meta_description' => "D $page"]);
            $this->assertSame(["T $page", "D $page"], $this->meta($url), $url);
        }
    }

    public function test_cart_has_own_meta(): void
    {
        $this->assertSame([
            'Корзина — Elitvid',
            'Товары, выбранные для заказа в Elitvid. Оформите заявку — менеджер свяжется с вами.',
        ], $this->meta('/cart'));
    }
}

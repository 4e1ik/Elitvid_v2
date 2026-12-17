<?php

namespace Tests\Feature;

use App\Models\Flower;
use App\Models\FlowerGroup;
use App\Models\Gallery;
use App\Models\PageContent;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlowersPageTest extends TestCase
{
    use RefreshDatabase;

    // без группы — своя группа на каждый цветок, т.е. своя строка списка (спека 038)
    private function flower(string $name, bool $active = true, ?string $article = 'CH0001', ?string $size = '60 см', ?FlowerGroup $group = null): Product
    {
        $group ??= FlowerGroup::create(['name' => 'Группа '.$name]);
        $product = Product::create(['name' => $name, 'slug' => 'flower-'.md5($name), 'article' => $article, 'product_type' => 'flower', 'active' => $active]);
        Flower::create(['product_id' => $product->id, 'size' => $size, 'flower_group_id' => $group->id]);
        $product->images()->create(['image' => 'public/images/flower.webp', 'main_image' => true]);

        return $product;
    }

    public function test_page_shows_active_flowers_with_size(): void
    {
        $this->flower('Гортензия');
        $this->flower('Скрытая роза', false);

        $this->get(route('flowers'))
            ->assertOk()
            ->assertSee('Коллекция цветов')
            ->assertSeeInOrder(['Гортензия', '60 см', 'CH0001'])
            ->assertSee('В корзину')
            ->assertDontSee('Скрытая роза')
            ->assertDontSee('Скачать каталог')
            ->assertDontSee('rd-pagination');
    }

    public function test_price_is_shown_only_when_filled(): void
    {
        $priced = $this->flower('Пион');
        $priced->flower->update(['price' => 'от 90 BYN']);
        $this->flower('Ромашка без цены');

        $html = $this->get(route('flowers'))->assertSee('от 90 BYN')->getContent();
        $this->assertSame(1, substr_count($html, 'от 90 BYN'));
    }

    public function test_empty_size_and_article_are_not_shown(): void
    {
        $this->flower('Ромашка', article: null, size: null);

        $this->get(route('flowers'))
            ->assertSee('Ромашка')
            ->assertDontSee('rd-plant__size')
            ->assertDontSee('rd-plant__article');
    }

    public function test_ten_per_page_in_order_of_adding(): void
    {
        foreach (range(1, 11) as $i) {
            $this->flower(sprintf('Цветок-%02d', $i));
        }

        $this->get(route('flowers'))
            ->assertSee('Цветок-10')
            ->assertDontSee('Цветок-11')
            ->assertSee(route('flowers', ['page' => 2]));

        $this->get(route('flowers', ['page' => 2]))
            ->assertOk()
            ->assertSee('Цветок-11')
            ->assertDontSee('Цветок-01');

        $this->get(route('flowers', ['page' => 99]))->assertNotFound();
    }

    public function test_html_in_name_and_size_is_escaped(): void
    {
        $this->flower('<script>alert(1)</script>', size: '<b>x</b>');

        $this->get(route('flowers'))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<b>x</b>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_description_and_gallery_from_page_content(): void
    {
        $page = PageContent::where('page', 'flowers')->firstOrFail();
        $page->update(['category_description' => '<p>Про цветы</p>', 'meta_title' => 'Цветы — Elitvid']);
        $gallery = Gallery::create(['type' => 'flowers', 'galleriable_id' => $page->id, 'galleriable_type' => PageContent::class, 'active' => 1]);
        $gallery->images()->create(['image' => 'public/images/work.webp']);

        $this->get(route('flowers'))
            ->assertSee('Про цветы')
            ->assertSee('Примеры работ')
            ->assertSee('Цветы — Elitvid');
    }

    public function test_catalog_tile_links_to_page(): void
    {
        $this->get(route('directions'))->assertSee(route('flowers'));
    }

    public function test_flower_added_from_list_shows_remove_and_cart_line(): void
    {
        $flower = $this->flower('Подсолнух');

        $this->from(route('flowers'))
            ->post(route('cart.add'), ['product_id' => $flower->id])
            ->assertRedirect(route('flowers'));

        $flowers = $this->get(route('flowers'));
        $flowers->assertDontSee(' · 1', false);
        $this->assertMatchesRegularExpression('/class="rd-qty__n"[^>]*>\s*1\s*</', $flowers->getContent());

        $this->get(route('cart.show'))
            ->assertSeeInOrder(['Подсолнух', '60 см', 'CH0001']);
    }

    public function test_hidden_flower_cannot_be_added_to_cart(): void
    {
        $flower = $this->flower('Скрытый', false);

        $this->post(route('cart.add'), ['product_id' => $flower->id])->assertSessionHasErrors('product_id');
    }

    public function test_hero_is_preloaded_and_zoom_is_allowed(): void
    {
        $this->get(route('flowers'))
            ->assertOk()
            ->assertSee('rel="preload" href="'.asset('elitvid_assets/redesign/images/flowers-hero.webp').'" as="image"', false)
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
    }

    public function test_group_is_one_row_with_active_variants_in_order(): void
    {
        $group = FlowerGroup::create(['name' => 'Ромашки-группа']);
        $this->flower('Ромашка белая', group: $group);
        $this->flower('Ромашка скрытая', false, group: $group);
        $this->flower('Ромашка жёлтая', group: $group);

        $this->get(route('flowers'))
            ->assertSeeInOrder(['Ромашка белая', 'Ромашка жёлтая'])
            ->assertDontSee('Ромашка скрытая')
            ->assertDontSee('Ромашки-группа')
            ->assertSee('data-flower-group="'.$group->id.'"', false)
            ->assertSee('rd-flower__arrow--prev', false)
            ->assertSee('rd-flower-popup', false);
    }

    public function test_single_variant_has_no_arrows(): void
    {
        $this->flower('Одинокий');

        $this->get(route('flowers'))->assertSee('Одинокий')->assertDontSee('rd-flower__arrow--prev', false);
    }

    public function test_group_without_active_variants_is_hidden_and_not_counted(): void
    {
        $this->flower('Скрытая роза', false);
        foreach (range(1, 10) as $i) {
            $this->flower(sprintf('Цветок-%02d', $i));
        }

        $this->get(route('flowers'))->assertDontSee('rd-pagination')->assertDontSee('Скрытая роза');
    }

    public function test_ten_groups_per_page_not_variants(): void
    {
        $group = FlowerGroup::create(['name' => 'Большая']);
        foreach (range(1, 12) as $i) {
            $this->flower(sprintf('Вид-%02d', $i), group: $group);
        }

        $this->get(route('flowers'))->assertSee('Вид-12')->assertDontSee('rd-pagination');
    }
}

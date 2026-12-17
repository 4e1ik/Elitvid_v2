<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\PageContent;
use App\Models\Plant;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantsPageTest extends TestCase
{
    use RefreshDatabase;

    private function plant(string $name, bool $active = true, ?string $article = 'CH0001'): Product
    {
        $product = Product::create(['name' => $name, 'slug' => 'plant-'.md5($name), 'article' => $article, 'product_type' => 'plant', 'active' => $active]);
        Plant::create(['product_id' => $product->id, 'length' => 95, 'width' => 110, 'height' => 135]);
        $product->images()->create(['image' => 'public/images/plant.webp', 'main_image' => true]);

        return $product;
    }

    public function test_page_shows_active_plants_with_dimensions(): void
    {
        $this->plant('Банановое дерево');
        $this->plant('Скрытая пальма', false);

        $this->get(route('plants'))
            ->assertOk()
            ->assertSee('Коллекция растений')
            ->assertSee('Банановое дерево')
            ->assertSee('CH0001')
            ->assertSeeInOrder(['L', '95', 'W', '110', 'H', '135'])
            ->assertSee('В корзину')
            ->assertDontSee('Скрытая пальма')
            ->assertDontSee('Скачать каталог')
            ->assertDontSee('rd-pagination');
    }

    public function test_price_is_shown_only_when_filled(): void
    {
        $priced = $this->plant('Фикус');
        $priced->plant->update(['price' => 'от 1 200 BYN']);
        $this->plant('Кактус');

        $html = $this->get(route('plants'))
            ->assertSee('Кактус')
            ->assertSeeInOrder(['Фикус', 'от 1 200 BYN'])
            ->getContent();
        $this->assertSame(1, substr_count($html, 'от 1 200 BYN'));
    }

    public function test_ten_per_page_in_order_of_adding(): void
    {
        foreach (range(1, 11) as $i) {
            $this->plant(sprintf('Растение-%02d', $i));
        }

        $this->get(route('plants'))
            ->assertSee('Растение-10')
            ->assertDontSee('Растение-11')
            ->assertSee('rd-pagination')
            ->assertSee(route('plants', ['page' => 2]));

        $this->get(route('plants', ['page' => 2]))
            ->assertOk()
            ->assertSee('Растение-11')
            ->assertDontSee('Растение-01');

        $this->get(route('plants', ['page' => 99]))->assertNotFound();
    }

    public function test_html_in_name_is_escaped(): void
    {
        $this->plant('<script>alert(1)</script>');

        $this->get(route('plants'))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_description_and_gallery_from_page_content(): void
    {
        $page = PageContent::where('page', 'plants')->firstOrFail();
        $page->update(['category_description' => '<p>Про растения</p>', 'meta_title' => 'Растения — Elitvid']);
        $gallery = Gallery::create(['type' => 'plants', 'galleriable_id' => $page->id, 'galleriable_type' => PageContent::class, 'active' => 1]);
        $gallery->images()->create(['image' => 'public/images/work.webp']);

        $this->get(route('plants'))
            ->assertSee('Про растения')
            ->assertSee('Примеры работ')
            ->assertSee('<title>', false)
            ->assertSee('Растения — Elitvid');
    }

    public function test_catalog_tile_and_footer_link_to_page(): void
    {
        $this->get(route('directions'))->assertSee(route('plants'));
    }

    public function test_plant_added_from_list_shows_remove_and_cart_line(): void
    {
        $plant = $this->plant('Стрелиция');

        $this->from(route('plants'))
            ->post(route('cart.add'), ['product_id' => $plant->id])
            ->assertRedirect(route('plants'));

        $plants = $this->get(route('plants'));
        $plants->assertDontSee(' · 1', false);
        $this->assertMatchesRegularExpression('/class="rd-qty__n"[^>]*>\s*1\s*</', $plants->getContent());

        $this->get(route('cart.show'))
            ->assertSee('Стрелиция')
            ->assertSee('CH0001')
            ->assertSeeInOrder(['L', '95', 'W', '110', 'H', '135']);
    }

    public function test_hidden_plant_cannot_be_added_to_cart(): void
    {
        $plant = $this->plant('Скрытая', false);

        $this->post(route('cart.add'), ['product_id' => $plant->id])->assertSessionHasErrors('product_id');
    }

    public function test_hero_is_preloaded_and_zoom_is_allowed(): void
    {
        $this->get(route('plants'))
            ->assertOk()
            ->assertSee('rel="preload" href="'.asset('elitvid_assets/redesign/images/plants-hero.webp').'" as="image"', false)
            ->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
    }
}

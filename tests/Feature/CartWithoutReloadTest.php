<?php

namespace Tests\Feature;

use App\Models\Flower;
use App\Models\FlowerGroup;
use App\Models\Plant;
use App\Models\Product;
use App\Models\Urn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Спека 039: кнопки корзины меняют корзину фоном; страница отдаёт обе формы товара, лишняя скрыта.
class CartWithoutReloadTest extends TestCase
{
    use RefreshDatabase;

    private function urn(): Product
    {
        $product = Product::create(['name' => 'TITAN', 'slug' => 'titan', 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $product->id, 'material' => 'полимербетон', 'data' => [['size' => '500*500*500', 'weight' => '', 'price' => '']]]);

        return $product;
    }

    /** форма товара на странице: [действие => скрыта ли] */
    private function forms(string $html, int $productId): array
    {
        preg_match_all('/<form[^>]*data-cart-product="'.$productId.'"[^>]*>/', $html, $m);
        $forms = [];
        foreach ($m[0] as $tag) {
            preg_match('/data-cart-action="(\w+)"/', $tag, $a);
            $forms[] = $a[1].(str_contains($tag, ' hidden') ? ':hidden' : ':shown');
        }

        return array_count_values($forms);
    }

    public function test_remove_answers_json_when_asked(): void
    {
        $urn = $this->urn();

        $this->withSession(['cart' => [$urn->id => 1]])
            ->postJson(route('cart.update', ['product' => $urn->id]), ['quantity' => 0])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertSessionHas('cart', []);
    }

    public function test_add_answers_json_and_hidden_product_is_refused(): void
    {
        $urn = $this->urn();
        $this->postJson(route('cart.add'), ['product_id' => $urn->id])->assertOk()->assertJson(['success' => true]);

        $urn->update(['active' => false]);
        $this->postJson(route('cart.add'), ['product_id' => $urn->id])->assertStatus(422);
    }

    public function test_product_card_has_both_forms_for_both_layouts(): void
    {
        $urn = $this->urn();

        $html = $this->get(route('show_urn_product', ['slug' => 'titan']))->getContent();
        $this->assertSame(['remove:hidden' => 2, 'add:shown' => 2], $this->forms($html, $urn->id));

        $this->post(route('cart.add'), ['product_id' => $urn->id]);
        $html = $this->get(route('show_urn_product', ['slug' => 'titan']))->getContent();
        $this->assertSame(['remove:shown' => 2, 'add:hidden' => 2], $this->forms($html, $urn->id));
    }

    public function test_plants_and_flowers_rows_have_both_forms(): void
    {
        $plant = Product::create(['name' => 'Фикус', 'slug' => 'fikus', 'product_type' => 'plant', 'active' => true]);
        Plant::create(['product_id' => $plant->id]);
        $flower = Product::create(['name' => 'Роза', 'slug' => 'roza', 'product_type' => 'flower', 'active' => true]);
        Flower::create(['product_id' => $flower->id, 'flower_group_id' => FlowerGroup::create(['name' => 'Розы'])->id]);

        $this->post(route('cart.add'), ['product_id' => $plant->id]);

        $plants = $this->get(route('plants'))->assertOk()->getContent();
        $flowers = $this->get(route('flowers'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/data-product="'.$plant->id.'"\s+data-size=""\s+data-qty="1"/', $plants);
        $this->assertMatchesRegularExpression('/data-cart-count[^>]*>\s*1\s*</', $plants);
        $this->assertMatchesRegularExpression('/data-product="'.$flower->id.'"\s+data-size=""\s+data-qty="0"/', $flowers);
        $this->assertStringContainsString('В корзину', $flowers);
    }

    public function test_cart_page_forms_refresh_in_place(): void
    {
        $urn = $this->urn();

        $html = $this->withSession(['cart' => [$urn->id => 1]])->get(route('cart.show'))->getContent();
        $this->assertSame(3, substr_count($html, 'data-cart-live')); // «−», «+» и «Удалить» меняют строку без перезагрузки
        $this->assertSame(1, substr_count($html, 'data-cart-refresh="'.route('cart.show').'"')); // «Очистить корзину»
        $this->assertStringNotContainsString('data-cart-product', $html);
    }
}

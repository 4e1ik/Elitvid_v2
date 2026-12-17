<?php

namespace Tests\Feature;

use App\Mail\OrderMail;
use App\Models\Bench;
use App\Models\Pot;
use App\Models\Product;
use App\Models\Urn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CartPageTest extends TestCase
{
    use RefreshDatabase;

    // спека 031: без файла на диске вместо фото показывается заглушка — кладём файлы на фейковый диск
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function pot(array $extra = []): Product
    {
        $product = Product::create(['name' => 'CUBE', 'slug' => 'cube', 'product_type' => 'pot', 'active' => true, ...$extra]);
        Pot::create(['product_id' => $product->id, 'material' => 'полистоун', 'collection' => 'square', 'data' => [
            ['size' => '40x40x40', 'weight' => '14 кг', 'price' => '483,00 BYN'],
            ['size' => '50x50x50', 'weight' => '22 кг', 'price' => '742,00 BYN'],
            ['size' => '', 'weight' => '', 'price' => ''],
        ]]);
        Storage::disk('public')->put('images/cube-main.webp', 'x');
        $product->images()->create(['image' => 'public/images/cube-main.webp', 'main_image' => true]);

        return $product;
    }

    private function bench(): Product
    {
        $product = Product::create(['name' => 'KOLONNA', 'slug' => 'kolonna', 'product_type' => 'bench', 'active' => true]);
        Bench::create(['product_id' => $product->id, 'material' => 'полистоун', 'collection' => 'solo', 'data' => [
            ['size' => 'L2875 мм B2630 мм H1200 мм', 'weight' => '500 кг', 'price' => null],
        ]]);

        return $product;
    }

    public function test_empty_cart_matches_mockup(): void
    {
        $this->get(route('cart.show'))
            ->assertOk()
            ->assertSee('Ваша корзина пуста')
            ->assertSee('Добавляйте товар и оставляйте заявку!')
            ->assertSee('Перейти в каталог')
            ->assertSee('href="'.route('directions').'"', false)
            ->assertDontSee('Очистить корзину');
    }

    public function test_filled_cart_shows_photo_article_and_all_variants(): void
    {
        $cube = $this->pot(['article' => 'CH-0784']);
        $bench = $this->bench();

        $html = $this->withSession(['cart' => [
            $cube->id => ['40x40x40' => 2],
            $bench->id => ['L2875 мм B2630 мм H1200 мм' => 1],
        ]])
            ->get(route('cart.show'))
            ->assertOk()
            ->assertSee('Ваша корзина')
            ->assertDontSee('Ваша корзина пуста')
            ->assertSee('storage/images/cube-main.webp')
            ->assertSee('CH-0784')
            ->assertSee('40x40x40')
            ->assertSee('14 кг')
            ->assertSee('483,00 BYN')
            ->assertSee('2 шт.')
            ->assertSee('Уменьшить количество')
            ->assertDontSee('50x50x50')
            ->assertDontSee('742,00 BYN')
            ->assertSee('L2875 мм B2630 мм H1200 мм')
            ->assertSee('open-order')
            ->assertSee('Очистить корзину')
            ->assertSee('data-cart-total="3"', false)
            ->getContent();

        // у скамейки нет цены — колонка «Стоимость» только у кашпо
        $this->assertSame(1, substr_count($html, '>Стоимость</th>'));
        // в корзине только добавленные размеры: один ряд кашпо, один ряд скамейки и две строки заголовков
        $this->assertSame(4, substr_count($html, '<tr>'));
    }

    public function test_decreasing_on_the_cart_page_keeps_the_size(): void
    {
        $cube = $this->pot();

        $this->withSession(['cart' => [$cube->id => ['40x40x40' => 2]]])
            ->from(route('cart.show'))
            ->post(route('cart.update', $cube), ['quantity' => 1, 'size' => '40x40x40'])
            ->assertRedirect(route('cart.show'))
            ->assertSessionHas('cart', [$cube->id => ['40x40x40' => 1]]);
    }

    public function test_pot_page_has_a_stepper_on_each_size(): void
    {
        $this->pot();

        $html = $this->get(route('show_pot_product', ['collection' => 'square', 'slug' => 'cube']))
            ->assertOk()
            ->assertSee('Оставить заявку')
            ->assertDontSee('Добавить в корзину')
            ->getContent();

        $this->assertSame(2, substr_count($html, 'data-cart-mode="size"'));
        $this->assertStringContainsString('40x40x40', $html);
        $this->assertStringContainsString('50x50x50', $html);
    }

    public function test_unavailable_product_has_no_details(): void
    {
        $cube = $this->pot(['article' => 'CH-0784', 'active' => false]);

        $this->withSession(['cart' => [$cube->id => 1]])
            ->get(route('cart.show'))
            ->assertOk()
            ->assertSee('Товар недоступен')
            ->assertDontSee('CH-0784')
            ->assertDontSee('40x40x40')
            ->assertDontSee('open-order');
    }

    public function test_article_is_escaped(): void
    {
        $cube = $this->pot(['article' => '<b>x</b>']);

        $this->withSession(['cart' => [$cube->id => 1]])
            ->get(route('cart.show'))
            ->assertSee('&lt;b&gt;x&lt;/b&gt;', false)
            ->assertDontSee('<b>x</b>', false);
    }

    public function test_order_keeps_article_and_mail_shows_it(): void
    {
        Mail::fake();
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true])]);
        $cube = $this->pot(['article' => 'CH-0784']);
        $bench = $this->bench();

        $this->withSession(['cart' => [$cube->id => 1, $bench->id => 1]])
            ->post(route('cart.place'), [
                'name' => 'Тест',
                'email' => 'test@example.com',
                'phone' => '291112233',
                'country' => '🇧🇾 +375',
                'g-recaptcha-response' => 'token',
                'consent' => '1',
            ])
            ->assertRedirect(route('thank-you', ['referrer' => route('cart.show')]));

        $this->assertDatabaseHas('order_items', ['product_id' => $cube->id, 'article' => 'CH-0784']);
        $this->assertDatabaseHas('order_items', ['product_id' => $bench->id, 'article' => null]);
        Mail::assertSent(OrderMail::class, fn (OrderMail $mail) => str_contains($mail->render(), 'CH-0784'));
    }

    private function urnWithImage(): Product
    {
        $product = Product::create(['name' => 'TITAN', 'slug' => 'titan', 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $product->id, 'material' => 'полимербетон', 'data' => [['size' => '500', 'weight' => '', 'price' => '']]]);
        $product->images()->create(['image' => 'public/images/titan.webp']);

        return $product;
    }

    private function saveArticle(User $user, Product $product, string $article): TestResponse
    {
        return $this->actingAs($user)->put(route('products.update', $product), [
            'name' => 'TITAN',
            'product_type' => 'urn',
            'material' => 'полимербетон',
            'article' => $article,
        ]);
    }

    public function test_admin_saves_article_and_sees_it_in_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $urn = $this->urnWithImage();

        $this->saveArticle($admin, $urn, 'UR-12')->assertSessionHasNoErrors();
        $this->assertSame('UR-12', $urn->fresh()->article);

        $this->actingAs($admin)->get(route('products.edit', $urn))
            ->assertOk()
            ->assertSee('name="article"', false)
            ->assertSee('value="UR-12"', false);
    }

    public function test_too_long_article_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $urn = $this->urnWithImage();

        $this->saveArticle($admin, $urn, str_repeat('A', 51))->assertSessionHasErrors('article');
        $this->assertNull($urn->fresh()->article);
    }

    public function test_viewer_cannot_save_article(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $urn = $this->urnWithImage();

        $this->saveArticle($viewer, $urn, 'UR-12');
        $this->assertNull($urn->fresh()->article);
    }

    public function test_create_form_has_article_field(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('create', ['route' => 'urns']))
            ->assertOk()
            ->assertSee('name="article"', false);
    }
}

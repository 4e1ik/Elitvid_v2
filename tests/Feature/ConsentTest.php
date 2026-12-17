<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Согласие на обработку ПД в форме заявки и корзине (спека 041, US2).
 */
class ConsentTest extends TestCase
{
    use RefreshDatabase;

    private const ERROR = 'Отметьте согласие на обработку персональных данных.';

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);
    }

    private function form(array $override = []): array
    {
        return array_merge([
            'name' => 'Тест',
            'email' => 'test@example.com',
            'country' => '+375',
            'phone' => '291112233',
            'g-recaptcha-response' => 'token',
        ], $override);
    }

    private function cart(): static
    {
        $cube = Product::create(['name' => 'CUBE', 'slug' => 'cube', 'product_type' => 'pot', 'active' => true]);

        return $this->withSession(['cart' => [$cube->id => 1]]);
    }

    public function test_application_without_consent_is_rejected(): void
    {
        foreach ([[], ['consent' => '0']] as $consent) {
            $this->postJson('/send_mail', $this->form($consent))
                ->assertUnprocessable()
                ->assertJsonPath('errors.consent.0', self::ERROR);
        }

        Mail::assertNothingSent();
        $this->assertDatabaseCount('mails', 0);
    }

    public function test_application_with_consent_is_accepted(): void
    {
        $this->postJson('/send_mail', $this->form(['consent' => '1']))->assertOk();

        $this->assertDatabaseCount('mails', 1);
    }

    public function test_order_without_consent_is_rejected(): void
    {
        $this->cart()->from(route('cart.show'))
            ->post('/cart/order', $this->form())
            ->assertRedirect(route('cart.show'))
            ->assertSessionHasErrors(['consent' => self::ERROR]);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_with_consent_is_accepted(): void
    {
        $this->cart()->post('/cart/order', $this->form(['consent' => '1']))
            ->assertRedirect(route('thank-you', ['referrer' => route('cart.show')]));

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_forms_show_unchecked_consent_with_policy_link(): void
    {
        $policy = route('static_page', ['slug' => config('legal.privacy')]);

        $home = $this->get('/')->assertOk();
        $home->assertSee('name="consent"', false)->assertSee($policy, false);
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*name="consent"[^>]*checked/', $home->getContent());

        $cart = $this->cart()->get(route('cart.show'))->assertOk();
        $this->assertSame(2, preg_match_all('/<input[^>]*name="consent"/', $cart->getContent()), 'заявка и заказ');
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*name="consent"[^>]*checked/', $cart->getContent());
    }

    public function test_recaptcha_is_not_loaded_with_the_page(): void
    {
        $html = $this->get('/')->getContent();

        preg_match('/function afterLoad\(\) \{(.*?)\n        \}/s', $html, $afterLoad);
        $this->assertNotEmpty($afterLoad, 'afterLoad() есть в разметке');
        $this->assertStringNotContainsString('RECAPTCHA', $afterLoad[1]);
    }
}

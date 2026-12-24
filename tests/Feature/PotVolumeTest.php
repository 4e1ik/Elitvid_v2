<?php

namespace Tests\Feature;

use App\Mail\OrderMail;
use App\Models\Bench;
use App\Models\Pot;
use App\Models\Product;
use App\Models\Urn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PotVolumeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function as(string $role): static
    {
        return $this->actingAs(User::factory()->create(['role' => $role]));
    }

    private function pot(array $data): Product
    {
        $product = Product::create(['name' => 'CUBE', 'slug' => 'cube', 'product_type' => 'pot', 'active' => true]);
        Pot::create(['product_id' => $product->id, 'material' => 'полистоун', 'collection' => 'Square_rectangular', 'data' => $data]);
        Storage::disk('public')->put('images/cube-main.webp', 'x');
        $product->images()->create(['image' => 'public/images/cube-main.webp', 'main_image' => true]);

        return $product;
    }

    private function potUrl(): string
    {
        return route('show_pot_product', ['collection' => 'kvadratnye-i-pryamougolnye', 'slug' => 'cube']);
    }

    private function updatePot(Product $product, array $data): TestResponse
    {
        return $this->as('admin')->put(route('products.update', $product), [
            'name' => 'CUBE',
            'product_type' => 'pot',
            'material' => 'полистоун',
            'collection' => 'Square_rectangular',
            'data' => $data,
        ]);
    }

    public function test_admin_saves_volume_including_spaces(): void
    {
        $product = $this->pot([['size' => '40x40x40', 'weight' => '14', 'price' => '1']]);

        $this->updatePot($product, [
            ['size' => '40x40x40', 'volume' => '1000 л', 'weight' => '14', 'price' => '1'],
            ['size' => '50x50x50', 'volume' => '   ', 'weight' => '22', 'price' => '2'],
        ])->assertSessionHasNoErrors();

        $saved = $product->fresh()->pot->data;
        $this->assertSame('1000 л', $saved[0]['volume']);
        $this->assertSame('   ', $saved[1]['volume']);
    }

    public function test_volume_longer_than_six_characters_is_rejected(): void
    {
        $product = $this->pot([['size' => '40x40x40', 'weight' => '14', 'price' => '1']]);

        $this->updatePot($product, [
            ['size' => '40x40x40', 'volume' => '1000 л.', 'weight' => '14', 'price' => '1'],
        ])->assertSessionHasErrors('data.0.volume');

        $this->assertArrayNotHasKey('volume', $product->fresh()->pot->data[0]);
    }

    public function test_guest_and_viewer_cannot_save_volume(): void
    {
        $product = $this->pot([['size' => '40x40x40', 'weight' => '14', 'price' => '1']]);
        $payload = [
            'name' => 'CUBE',
            'product_type' => 'pot',
            'material' => 'полистоун',
            'collection' => 'Square_rectangular',
            'data' => [['size' => '40x40x40', 'volume' => '1000 л', 'weight' => '14', 'price' => '1']],
        ];

        $this->put(route('products.update', $product), $payload)->assertRedirect(route('login'));
        $this->as('viewer')->put(route('products.update', $product), $payload);
        $this->assertArrayNotHasKey('volume', $product->fresh()->pot->data[0]);
    }

    public function test_urn_update_does_not_store_volume(): void
    {
        $product = Product::create(['name' => 'TITAN', 'slug' => 'titan', 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $product->id, 'material' => 'полимербетон', 'data' => [['size' => '500', 'weight' => '', 'price' => '']]]);
        $product->images()->create(['image' => 'public/images/titan.webp']);

        $this->as('admin')->put(route('products.update', $product), [
            'name' => 'TITAN',
            'product_type' => 'urn',
            'material' => 'полимербетон',
            'data' => [['size' => '500', 'volume' => '1000 л', 'weight' => '', 'price' => '']],
        ])->assertSessionHasNoErrors();

        $this->assertArrayNotHasKey('volume', $product->fresh()->urn->data[0]);
    }

    public function test_pot_forms_and_lists_show_volume_urn_form_does_not(): void
    {
        $product = $this->pot([['size' => '40x40x40', 'volume' => '1000 л', 'weight' => '14', 'price' => '1']]);

        $this->as('admin')->get(route('create', ['route' => 'pots']))
            ->assertOk()
            ->assertSee('Литраж')
            ->assertSee('name="data[0][volume]"', false);

        $html = $this->as('admin')->get(route('products.edit', $product))->assertOk()->getContent();
        $this->assertTrue(strpos($html, 'data[0][size]') < strpos($html, 'data[0][volume]'));
        $this->assertTrue(strpos($html, 'data[0][volume]') < strpos($html, 'data[0][weight]'));

        $this->as('admin')->get(route('admin_square_rectangular_pots'))
            ->assertOk()
            ->assertSee('Литраж')
            ->assertSee('1000 л');

        $this->as('admin')->get(route('create', ['route' => 'urns']))
            ->assertOk()
            ->assertDontSee('name="data[0][volume]"', false);
    }

    public function test_product_page_shows_volume_column_when_any_size_has_volume(): void
    {
        $this->pot([
            ['size' => '40x40x40', 'volume' => '1000 л', 'weight' => '14', 'price' => '483,00 BYN'],
            ['size' => '50x50x50', 'volume' => '', 'weight' => '22', 'price' => '742,00 BYN'],
        ]);

        $html = $this->get($this->potUrl())->assertOk()->assertSee('Литраж')->assertSee('1000 л')->getContent();
        $this->assertGreaterThanOrEqual(3, substr_count($html, 'table_row__vertical-line'));
        $this->assertTrue(strpos($html, 'Размер') < strpos($html, 'Литраж'));
        $this->assertTrue(strpos($html, 'Литраж') < strpos($html, 'Вес'));
    }

    public function test_product_page_shows_volume_column_for_spaces_only(): void
    {
        $this->pot([
            ['size' => '40x40x40', 'volume' => '   ', 'weight' => '14', 'price' => '1'],
        ]);

        $this->get($this->potUrl())->assertOk()->assertSee('Литраж');
    }

    public function test_product_page_hides_volume_column_when_all_empty(): void
    {
        $this->pot([
            ['size' => '40x40x40', 'weight' => '14', 'price' => '1'],
        ]);

        $html = $this->get($this->potUrl())->assertOk()->assertDontSee('Литраж')->getContent();
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'table_row__vertical-line'));
    }

    public function test_cart_and_mail_include_volume_when_present(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);
        $cube = $this->pot([
            ['size' => '40x40x40', 'volume' => '1000 л', 'weight' => '14 кг', 'price' => '483,00 BYN'],
            ['size' => '50x50x50', 'volume' => '', 'weight' => '22 кг', 'price' => '742,00 BYN'],
        ]);

        $this->withSession(['cart' => [$cube->id => ['40x40x40' => 2]]])
            ->get(route('cart.show'))
            ->assertOk()
            ->assertSee('Литраж')
            ->assertSee('1000 л');

        $this->withSession(['cart' => [$cube->id => ['50x50x50' => 1]]])
            ->get(route('cart.show'))
            ->assertOk()
            ->assertDontSee('Литраж');

        $this->withSession(['cart' => [$cube->id => ['40x40x40' => 2]]])
            ->post('/cart/order', [
                'name' => 'Тест',
                'email' => 'test@example.com',
                'phone' => '291112233',
                'country' => '🇧🇾 +375',
                'g-recaptcha-response' => 'token',
                'consent' => '1',
            ]);

        Mail::assertSent(OrderMail::class, fn (OrderMail $mail) => str_contains($mail->render(), 'CUBE, 40x40x40, 1000 л'));
    }

    public function test_bench_and_urn_pages_have_lines_between_text_columns(): void
    {
        $bench = Product::create(['name' => 'SKAMYA', 'slug' => 'skamya', 'product_type' => 'bench', 'active' => true]);
        Bench::create(['product_id' => $bench->id, 'material' => 'бетон', 'collection' => 'lines', 'data' => [
            ['size' => '100', 'weight' => '10', 'price' => '1'],
        ]]);
        $urn = Product::create(['name' => 'TITAN', 'slug' => 'titan', 'product_type' => 'urn', 'active' => true]);
        Urn::create(['product_id' => $urn->id, 'material' => 'полимербетон', 'data' => [
            ['size' => '500', 'weight' => '10', 'price' => '1'],
        ]]);

        $benchHtml = $this->get(route('show_bench_product', ['collection' => 'lines', 'slug' => 'skamya']))->assertOk()->getContent();
        $urnHtml = $this->get(route('show_urn_product', ['slug' => 'titan']))->assertOk()->getContent();

        $this->assertGreaterThanOrEqual(2, substr_count($benchHtml, 'table_row__vertical-line'));
        $this->assertGreaterThanOrEqual(2, substr_count($urnHtml, 'table_row__vertical-line'));
        $this->assertStringNotContainsString('Литраж', $urnHtml);
    }

    public function test_create_pot_store_keeps_volume(): void
    {
        $this->as('admin')->post(route('products.store'), [
            'name' => 'NEWPOT',
            'product_type' => 'pot',
            'material' => 'полистоун',
            'collection' => 'Round',
            'data' => [['size' => '40x40', 'volume' => '12 л', 'weight' => '6', 'price' => '1']],
            'image' => [UploadedFile::fake()->image('pot.jpg')],
        ])->assertSessionHasNoErrors();

        $pot = Product::where('name', 'NEWPOT')->firstOrFail()->pot;
        $this->assertSame('12 л', $pot->data[0]['volume']);
    }
}

<?php

namespace Tests\Feature;

use App\Helpers\ProductRouteCreatingHelper;
use App\Models\Bench;
use App\Models\Pot;
use App\Models\Product;
use App\Models\Urn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

// Спека 037: после сохранения товара админка возвращает в список его коллекции.
class ProductAdminRedirectTest extends TestCase
{
    use RefreshDatabase;

    private function product(string $type, ?string $collection): Product
    {
        $product = Product::create(['name' => 'TEST', 'slug' => 'test', 'product_type' => $type, 'active' => true]);
        $data = ['product_id' => $product->id, 'collection' => $collection, 'material' => 'бетон', 'data' => []];
        match ($type) {
            'bench' => Bench::create($data),
            'pot' => Pot::create($data),
            'urn' => Urn::create($data),
        };

        return $product->refresh();
    }

    public static function collections(): array
    {
        return [
            'bench lines' => ['bench', 'lines', 'admin_benches_lines'],
            'bench Solo' => ['bench', 'Solo', 'admin_benches_solo'],
            'bench Verona' => ['bench', 'Verona', 'admin_benches_verona'],
            'bench Stones' => ['bench', 'Stones', 'admin_benches_stones'],
            'bench Street_furniture' => ['bench', 'Street_furniture', 'admin_benches_street_furniture'],
            'pot Round' => ['pot', 'Round', 'admin_round_pots'],
            'pot Square_rectangular' => ['pot', 'Square_rectangular', 'admin_square_rectangular_pots'],
            'urn' => ['urn', null, 'admin_urns'],
        ];
    }

    #[DataProvider('collections')]
    public function test_return_route_is_the_collection_list(string $type, ?string $collection, string $route): void
    {
        $this->assertSame(route($route), app(ProductRouteCreatingHelper::class)->route($this->product($type, $collection)));
    }

    #[DataProvider('benchCollections')]
    public function test_bench_update_redirects_to_its_list(string $collection, string $route): void
    {
        $product = $this->product('bench', $collection);
        $product->images()->create(['image' => 'public/images/test.webp', 'main_image' => true]); // у скамьи обязательно одно фото

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->put(route('products.update', $product), ['name' => 'TEST 2', 'material' => 'бетон', 'collection' => $collection])
            ->assertRedirect(route($route));
    }

    public static function benchCollections(): array
    {
        return ['lines' => ['lines', 'admin_benches_lines'], 'Solo' => ['Solo', 'admin_benches_solo']];
    }
}

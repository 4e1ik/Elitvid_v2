<?php

namespace App\Repositories\Admin;

use App\DTO\FlowerData;
use App\Models\Flower;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class FlowerRepository
{
    /**
     * @return Collection<int, Flower>
     */
    public function all(): Collection
    {
        return Flower::query()->with(['product.images', 'group'])->orderBy('id')->get();
    }

    public function create(FlowerData $data, string $slug): Product
    {
        return DB::transaction(function () use ($data, $slug) {
            $product = Product::query()->create($this->productFields($data) + ['product_type' => 'flower', 'slug' => $slug]);
            $product->flower()->create(['size' => $data->size, 'flower_group_id' => $data->groupId]);

            return $product;
        });
    }

    public function update(Flower $flower, FlowerData $data): Product
    {
        return DB::transaction(function () use ($flower, $data) {
            $flower->update(['size' => $data->size, 'flower_group_id' => $data->groupId]);
            $flower->product->update($this->productFields($data));

            return $flower->product;
        });
    }

    public function delete(Flower $flower): void
    {
        // Сначала строка цветка, потом товар. Иначе база отвечает 1451,
        // если у flowers.product_id нет ON DELETE CASCADE (спека 018, FR-005).
        $product = $flower->product;
        $flower->delete();
        $product?->delete();
    }

    /**
     * @return array<string, mixed>
     */
    private function productFields(FlowerData $data): array
    {
        return ['name' => $data->name, 'article' => $data->article, 'active' => $data->active];
    }
}

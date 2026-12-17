<?php

namespace App\Repositories\Admin;

use App\DTO\PlantData;
use App\Models\Plant;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PlantRepository
{
    /**
     * @return Collection<int, Plant>
     */
    public function all(): Collection
    {
        return Plant::query()->with('product.images')->orderBy('id')->get();
    }

    public function create(PlantData $data, string $slug): Product
    {
        return DB::transaction(function () use ($data, $slug) {
            $product = Product::query()->create($this->productFields($data) + ['product_type' => 'plant', 'slug' => $slug]);
            $product->plant()->create($this->plantFields($data));

            return $product;
        });
    }

    public function update(Plant $plant, PlantData $data): Product
    {
        return DB::transaction(function () use ($plant, $data) {
            $plant->update($this->plantFields($data));
            $plant->product->update($this->productFields($data));

            return $plant->product;
        });
    }

    public function delete(Plant $plant): void
    {
        // строка plants удаляется каскадом
        $plant->product->delete();
    }

    /**
     * @return array<string, mixed>
     */
    private function productFields(PlantData $data): array
    {
        return ['name' => $data->name, 'article' => $data->article, 'active' => $data->active];
    }

    /**
     * @return array<string, int|string|null>
     */
    private function plantFields(PlantData $data): array
    {
        return ['length' => $data->length, 'width' => $data->width, 'height' => $data->height, 'price' => $data->price];
    }
}

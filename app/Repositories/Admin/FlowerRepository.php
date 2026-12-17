<?php

namespace App\Repositories\Admin;

use App\DTO\FlowerData;
use App\Models\Flower;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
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
            $product->flower()->create(['size' => $data->size, 'price' => $data->price, 'flower_group_id' => $data->groupId]);

            return $product;
        });
    }

    public function update(Flower $flower, FlowerData $data): Product
    {
        return DB::transaction(function () use ($flower, $data) {
            $flower->update(['size' => $data->size, 'price' => $data->price, 'flower_group_id' => $data->groupId]);
            $flower->product->update($this->productFields($data));

            return $flower->product;
        });
    }

    public function delete(Flower $flower): void
    {
        // Сначала строка цветка, потом товар. Иначе база отвечает 1451,
        // если у flowers.product_id нет ON DELETE CASCADE (спека 018, FR-005).
        $product = $flower->product;
        $this->deleteRow($flower);
        if ($product) {
            $this->deleteRow($product);
        }
    }

    /**
     * MariaDB на проде отвечает 1615 на подготовленный DELETE из products.
     * Повтор тем же текстом запроса, без подготовленного statement.
     */
    private function deleteRow(Model $model): void
    {
        try {
            $model->delete();
        } catch (QueryException $e) {
            if (! str_contains($e->getMessage(), '1615')) {
                throw $e;
            }

            $table = str_replace('`', '', $model->getTable());
            DB::unprepared('DELETE FROM `'.$table.'` WHERE `id` = '.(int) $model->getKey());
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function productFields(FlowerData $data): array
    {
        return ['name' => $data->name, 'article' => $data->article, 'active' => $data->active];
    }
}

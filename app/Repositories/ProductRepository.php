<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    /**
     * @param  array<int>  $ids
     * @return Collection<int, Product>
     */
    public function forCart(array $ids): Collection
    {
        // shortcut: связи типа и картинки грузятся лениво — в корзине единицы позиций; при росте добавить with()
        return Product::query()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');
    }
}

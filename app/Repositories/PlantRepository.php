<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PlantRepository
{
    /**
     * @return LengthAwarePaginator<int, Product>
     */
    public function activePage(int $perPage): LengthAwarePaginator
    {
        return Product::query()
            ->where('product_type', 'plant')
            ->where('active', 1)
            ->has('plant')
            ->with(['plant', 'images'])
            ->orderBy('id')
            ->paginate($perPage);
    }
}

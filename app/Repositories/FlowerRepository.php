<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FlowerRepository
{
    /**
     * @return LengthAwarePaginator<int, Product>
     */
    public function activePage(int $perPage): LengthAwarePaginator
    {
        return Product::query()
            ->where('product_type', 'flower')
            ->where('active', 1)
            ->has('flower')
            ->with(['flower', 'images'])
            ->orderBy('id')
            ->paginate($perPage);
    }
}

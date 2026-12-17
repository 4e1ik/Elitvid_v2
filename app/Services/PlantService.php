<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\PlantRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PlantService
{
    public function __construct(
        public PlantRepository $plants,
        public CartService $cartService,
    ) {}

    /**
     * Страница списка «Растения»: 10 включённых растений, у каждого готовый флаг in_cart для кнопки.
     *
     * @return LengthAwarePaginator<int, Product>
     */
    public function page(): LengthAwarePaginator
    {
        $page = $this->plants->activePage(10);
        foreach ($page->items() as $product) {
            $product->setAttribute('cart_qty', $this->cartService->quantity($product->id));
        }

        return $page;
    }
}

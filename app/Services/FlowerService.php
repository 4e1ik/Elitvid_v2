<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\FlowerRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FlowerService
{
    public function __construct(
        public FlowerRepository $flowers,
        public CartService $cartService,
    ) {}

    /**
     * Страница списка «Цветы»: 10 включённых цветов, у каждого готовый флаг in_cart для кнопки.
     *
     * @return LengthAwarePaginator<int, Product>
     */
    public function page(): LengthAwarePaginator
    {
        $page = $this->flowers->activePage(10);
        foreach ($page->items() as $product) {
            $product->setAttribute('in_cart', $this->cartService->has($product->id));
        }

        return $page;
    }
}

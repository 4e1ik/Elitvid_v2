<?php

namespace App\Services;

use App\Models\FlowerGroup;
use App\Repositories\FlowerRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FlowerService
{
    public function __construct(
        public FlowerRepository $flowers,
        public CartService $cartService,
    ) {}

    /**
     * Страница списка «Цветы»: 10 групп, у каждого вида готовый флаг in_cart для кнопки.
     *
     * @return LengthAwarePaginator<int, FlowerGroup>
     */
    public function page(): LengthAwarePaginator
    {
        $page = $this->flowers->activeGroupsPage(10);
        foreach ($page->items() as $group) {
            foreach ($group->flowers as $flower) {
                $flower->product->setAttribute('cart_qty', $this->cartService->quantity($flower->product->id));
            }
        }

        return $page;
    }
}

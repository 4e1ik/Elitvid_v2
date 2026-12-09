<?php

namespace App\Repositories;

use App\Models\FlowerGroup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class FlowerRepository
{
    /**
     * Группы, где есть включённые цветы; у группы — только включённые виды, в порядке добавления (спека 038).
     *
     * @return LengthAwarePaginator<int, FlowerGroup>
     */
    public function activeGroupsPage(int $perPage): LengthAwarePaginator
    {
        $active = fn ($flower) => $flower->whereHas('product', fn (Builder $product) => $product->where('active', 1));

        return FlowerGroup::query()
            ->whereHas('flowers', $active)
            ->with(['flowers' => fn ($flowers) => $active($flowers)->orderBy('id')->with('product.images')])
            ->orderBy('id')
            ->paginate($perPage);
    }
}

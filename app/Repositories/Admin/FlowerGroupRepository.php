<?php

namespace App\Repositories\Admin;

use App\DTO\FlowerGroupData;
use App\Models\FlowerGroup;
use Illuminate\Database\Eloquent\Collection;

class FlowerGroupRepository
{
    /**
     * @return Collection<int, FlowerGroup>
     */
    public function all(): Collection
    {
        return FlowerGroup::query()->withCount('flowers')->orderBy('id')->get();
    }

    public function create(FlowerGroupData $data): void
    {
        FlowerGroup::query()->create(['name' => $data->name]);
    }

    public function update(FlowerGroup $group, FlowerGroupData $data): void
    {
        $group->update(['name' => $data->name]);
    }

    /**
     * Удаляет только пустую группу; false — в группе есть цветы.
     */
    public function deleteIfEmpty(FlowerGroup $group): bool
    {
        return FlowerGroup::query()->whereKey($group->id)->doesntHave('flowers')->delete() > 0;
    }
}

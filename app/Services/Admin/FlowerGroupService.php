<?php

namespace App\Services\Admin;

use App\DTO\FlowerGroupData;
use App\Models\FlowerGroup;
use App\Repositories\Admin\FlowerGroupRepository;
use Illuminate\Database\Eloquent\Collection;

class FlowerGroupService
{
    public function __construct(
        public FlowerGroupRepository $groups,
    ) {}

    /**
     * @return Collection<int, FlowerGroup>
     */
    public function all(): Collection
    {
        return $this->groups->all();
    }

    public function create(FlowerGroupData $data): void
    {
        $this->groups->create($data);
    }

    public function update(FlowerGroup $group, FlowerGroupData $data): void
    {
        $this->groups->update($group, $data);
    }

    public function delete(FlowerGroup $group): bool
    {
        return $this->groups->deleteIfEmpty($group);
    }
}

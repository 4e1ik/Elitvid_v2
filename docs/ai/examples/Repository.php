<?php

/*
 * ЭТАЛОН СЛОЯ: Repository — доступ к данным. Правила — docs/ai/layers.md.
 * Из SevTech: здесь и только здесь Eloquent и построение запросов; имена методов говорят,
 * что вернут (exists…, create…, latest…); общий построитель запроса переиспользуется;
 * методы экземпляра, не static; без сырого SQL, пока хватает построителя запросов.
 * Отличия Elitvid: без интерфейса, Laravel внедряет класс сам; несколько записей —
 * в DB::transaction внутри репозитория (как OrderRepository::create).
 */

namespace App\Repositories\Admin;

use App\DTO\CreateEntityData;
use App\Models\Entity;
use Illuminate\Database\Eloquent\Builder;

class EntityRepository
{
    /**
     * @return Builder<Entity>
     */
    public function latest(): Builder
    {
        return Entity::query()->latest();
    }

    public function activeTitleExists(string $title): bool
    {
        return Entity::query()->where('is_active', true)->where('title', $title)->exists();
    }

    public function create(CreateEntityData $data): int
    {
        return Entity::query()->create([
            'title' => $data->title,
            'slug' => $data->slug,
            'description' => $data->description,
            'is_active' => $data->isActive,
        ])->id;
    }
}

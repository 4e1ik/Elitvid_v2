<?php

/*
 * ЭТАЛОН СЛОЯ: Service — сценарий и правила предметной области. Правила — docs/ai/layers.md.
 * Из SevTech: принимает DTO, возвращает простой результат; один публичный метод = один сценарий;
 * нарушено правило → исключение с понятным текстом; неочевидный шаг — комментарий «зачем»;
 * в Eloquent/DB сам не ходит, не читает Auth/Request — всё нужное приходит в DTO.
 * Отличия Elitvid: репозиторий — конкретный класс без интерфейса (как OrderService → OrderRepository);
 * ожидаемая ошибка — встроенный \DomainException; транзакция записи — в репозитории.
 */

namespace App\Services\Admin;

use App\DTO\CreateEntityData;
use App\Repositories\Admin\EntityRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EntityService
{
    public function __construct(
        public EntityRepository $entities,
    ) {}

    public function page(): LengthAwarePaginator
    {
        return $this->entities->latest()->paginate(20);
    }

    public function create(CreateEntityData $data): int
    {
        // Активных записей с одним названием не бывает: на сайте их не отличить друг от друга.
        if ($data->isActive && $this->entities->activeTitleExists($data->title)) {
            throw new \DomainException('Активная запись с таким названием уже есть.');
        }

        return $this->entities->create($data);
    }
}

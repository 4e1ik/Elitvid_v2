<?php

/*
 * ЭТАЛОН СЛОЯ: DTO — объект данных между слоями. Правила — docs/ai/layers.md.
 * Из SevTech: только данные через конструктор, без логики; обязательные поля первыми,
 * необязательные — со значениями по умолчанию; создаётся именованными аргументами;
 * final readonly — нельзя изменить после создания; свойства в camelCase.
 * Отличие Elitvid: лежит прямо в App\DTO, имя — <Действие><Сущность>Data (как PlaceOrderData).
 */

namespace App\DTO;

final readonly class CreateEntityData
{
    public function __construct(
        public string $title,
        public string $slug,
        public ?string $description = null,
        public bool $isActive = false,
    ) {}
}

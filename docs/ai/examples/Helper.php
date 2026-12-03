<?php

/*
 * ЭТАЛОН: Helper — повторяющийся код. Правила — docs/ai/layers.md, «Повторяющийся код — в Helper».
 * Из SevTech: лежит в App\Helpers, имя — <Что делает>Helper, класс final; static-методы с точными
 * типами; чистая функция — без БД, сети, Auth, Request и состояния; «магические» значения — в
 * константах; некорректный вход → предсказуемый результат (null); вызывается из любого слоя.
 * Отличие Elitvid: существующие app/Helpers этому не следуют и образцом не служат.
 * На каждый публичный метод — unit-тест в tests/Unit/Helpers/.
 */

namespace App\Helpers;

final class TextNormalizerHelper
{
    private const MAX_LENGTH = 255;

    private const MULTIPLE_SPACES = '/\s+/u';

    /**
     * Приводит произвольный текст к единому виду для сравнения и хранения.
     *
     * @return string|null null — если после очистки текст пустой или слишком длинный
     */
    public static function normalize(string $raw): ?string
    {
        // Схлопываем пробелы, табы и переводы строк, убираем края, нижний регистр с кириллицей
        $value = mb_strtolower(trim(preg_replace(self::MULTIPLE_SPACES, ' ', $raw)));

        if ($value === '' || mb_strlen($value) > self::MAX_LENGTH) {
            return null;
        }

        return $value;
    }
}

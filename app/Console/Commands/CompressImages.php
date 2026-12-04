<?php

namespace App\Console\Commands;

use App\Repositories\ImageRepository;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

// Пережимает уже загруженные фото по правилу ImageService (спека 023). Пути в базе не меняются.
class CompressImages extends Command
{
    protected $signature = 'images:compress';

    protected $description = 'Пережать фото из таблицы images: длинная сторона до 1920 px, webp q80, на том же пути';

    // Копия должна быть легче хотя бы на 10 %, иначе файл уже пережат — повторный запуск его не трогает.
    private const MIN_SAVING = 0.9;

    public function handle(ImageRepository $images): int
    {
        $disk = Storage::disk('public');
        $compressed = $kept = 0;
        $skipped = [];

        foreach ($images->paths() as $dbPath) {
            $path = ltrim(str_replace('public/', '', $dbPath), '/');
            if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'webp' || ! $disk->exists($path)) {
                $skipped[] = "$path: не webp или нет файла";

                continue;
            }

            try {
                $bytes = (string) ImageManager::gd()->read($disk->path($path))
                    ->scaleDown(ImageService::MAX_SIDE, ImageService::MAX_SIDE)
                    ->toWebp(ImageService::WEBP_QUALITY);
            } catch (\Throwable $e) {
                $skipped[] = "$path: {$e->getMessage()}";

                continue;
            }

            if (strlen($bytes) > $disk->size($path) * self::MIN_SAVING) {
                $kept++;

                continue;
            }

            $disk->put($path, $bytes);
            $compressed++;
        }

        $this->info("Пережато: $compressed, оставлено как есть: $kept, пропущено: ".count($skipped));
        foreach ($skipped as $line) {
            $this->line("  - $line");
        }

        return self::SUCCESS;
    }
}

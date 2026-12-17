<?php

namespace App\DTO;

use Illuminate\Http\UploadedFile;

final readonly class PlantData
{
    public function __construct(
        public string $name,
        public ?string $article,
        public ?int $length,
        public ?int $width,
        public ?int $height,
        public ?string $price,
        public bool $active,
        public ?UploadedFile $image,
    ) {}
}

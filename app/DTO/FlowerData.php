<?php

namespace App\DTO;

use Illuminate\Http\UploadedFile;

final readonly class FlowerData
{
    public function __construct(
        public string $name,
        public ?string $article,
        public ?string $size,
        public bool $active,
        public ?UploadedFile $image,
        public int $groupId,
    ) {}
}

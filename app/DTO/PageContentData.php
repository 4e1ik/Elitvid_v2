<?php

namespace App\DTO;

use Illuminate\Http\UploadedFile;

final readonly class PageContentData
{
    /**
     * @param  UploadedFile[]  $galleryImages
     * @param  array<int, ?string>  $galleryDescriptions
     */
    public function __construct(
        public ?string $metaTitle = null,
        public ?string $metaDescription = null,
        public ?string $categoryDescription = null,
        public bool $galleryActive = false,
        public array $galleryImages = [],
        public array $galleryDescriptions = [],
        public ?string $title = null,
        public ?string $subtitle = null,
        public ?UploadedFile $mainImage = null,
        public ?string $mainImageDescription = null,
        public ?string $menuName = null,
        public ?UploadedFile $menuImage = null,
        public ?string $menuImageDescription = null,
    ) {}
}

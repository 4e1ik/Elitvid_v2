<?php

namespace App\Services\Admin;

use App\DTO\PageContentData;
use App\Models\Gallery;
use App\Models\PageContent;
use App\Services\ImageService;
use Illuminate\Support\Facades\DB;

class PageContentService
{
    public function __construct(
        public ImageService $imageService
    ) {}

    public function update(PageContentData $data, PageContent $pageContent)
    {
        return DB::transaction(function () use ($data, $pageContent) {
            $pageContent->update([
                'meta_title' => $data->metaTitle,
                'meta_description' => $data->metaDescription,
                'category_description' => $data->categoryDescription,
                'title' => $data->title,
                'subtitle' => $data->subtitle,
            ] + ($pageContent->hasMenuTile() ? ['menu_name' => $data->menuName] : []));

            $gallery = $pageContent->gallery;
            if (! $gallery) {
                $gallery = Gallery::create([
                    'type' => $pageContent->page,
                    'galleriable_id' => $pageContent->id,
                    'galleriable_type' => PageContent::class,
                    'active' => 1,
                ]);
            } else {
                $gallery->update(['active' => $data->galleryActive]);
            }

            if ($data->galleryImages) {
                $this->imageService->save(
                    images: $data->galleryImages, model: $gallery,
                    // форма шлёт строки, ImageService ждёт ['description_image' => ...] на каждое фото
                    imageData: array_map(fn ($d) => ['description_image' => $d], $data->galleryDescriptions)
                );
            }

            if ($data->mainImage) {
                $this->imageService->replaceFlagged($pageContent, $data->mainImage, 'main_image', $data->mainImageDescription);
            }

            if ($data->menuImage) {
                $this->imageService->replaceFlagged($pageContent, $data->menuImage, 'menu_image', $data->menuImageDescription);
            }
        });
    }
}

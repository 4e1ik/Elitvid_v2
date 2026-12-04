<?php

namespace App\Services\Admin;

use App\DTO\FlowerData;
use App\Helpers\SlugGenerateHelper;
use App\Models\Flower;
use App\Repositories\Admin\FlowerRepository;
use App\Services\ImageService;
use Illuminate\Database\Eloquent\Collection;

class FlowerService
{
    public function __construct(
        public FlowerRepository $flowers,
        public ImageService $imageService,
        public SlugGenerateHelper $slugGenerateHelper,
    ) {}

    /**
     * @return Collection<int, Flower>
     */
    public function all(): Collection
    {
        return $this->flowers->all();
    }

    public function create(FlowerData $data): void
    {
        // страницы цветка нет, но products.slug обязателен по схеме — заполняем из названия
        $product = $this->flowers->create($data, $this->slugGenerateHelper->slug($data->name));
        $this->imageService->save(images: [$data->image], model: $product, imageData: [['main_image' => true]]);
    }

    public function update(Flower $flower, FlowerData $data): void
    {
        $product = $this->flowers->update($flower, $data);
        if ($data->image === null) {
            return;
        }

        // одно фото: новое сохраняем раньше, чем удаляем старое, чтобы не остаться без фото при сбое
        $old = $product->images()->get();
        $this->imageService->save(images: [$data->image], model: $product, imageData: [['main_image' => true]]);
        $old->each(fn ($image) => $this->imageService->delete($image));
    }

    public function delete(Flower $flower): void
    {
        $flower->product->images->each(fn ($image) => $this->imageService->delete($image));
        $this->flowers->delete($flower);
    }
}

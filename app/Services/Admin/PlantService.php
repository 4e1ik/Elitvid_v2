<?php

namespace App\Services\Admin;

use App\DTO\PlantData;
use App\Helpers\SlugGenerateHelper;
use App\Models\Plant;
use App\Repositories\Admin\PlantRepository;
use App\Services\ImageService;
use Illuminate\Database\Eloquent\Collection;

class PlantService
{
    public function __construct(
        public PlantRepository $plants,
        public ImageService $imageService,
        public SlugGenerateHelper $slugGenerateHelper,
    ) {}

    /**
     * @return Collection<int, Plant>
     */
    public function all(): Collection
    {
        return $this->plants->all();
    }

    public function create(PlantData $data): void
    {
        // страницы растения нет, но products.slug обязателен по схеме — заполняем из названия, как у других товаров
        $product = $this->plants->create($data, $this->slugGenerateHelper->slug($data->name));
        $this->imageService->save(images: [$data->image], model: $product, imageData: [['main_image' => true]]);
    }

    public function update(Plant $plant, PlantData $data): void
    {
        $product = $this->plants->update($plant, $data);
        if ($data->image === null) {
            return;
        }

        // у растения одно фото: новое сохраняем раньше, чем удаляем старое, чтобы не остаться без фото при сбое
        $old = $product->images()->get();
        $this->imageService->save(images: [$data->image], model: $product, imageData: [['main_image' => true]]);
        $old->each(fn ($image) => $this->imageService->delete($image));
    }

    public function delete(Plant $plant): void
    {
        $plant->product->images->each(fn ($image) => $this->imageService->delete($image));
        $this->plants->delete($plant);
    }
}

<?php

namespace App\Services\Admin;

use App\Helpers\SlugGenerateHelper;
use App\Models\Bench;
use App\Models\Pot;
use App\Models\Product;
use App\Models\Urn;
use App\Services\ImageService;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function __construct(
        public ImageService $imageService,
        public SlugGenerateHelper $slugGenerateHelper,
    ) {}

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (empty($data['slug']) && ! empty($data['name'])) {
                $data['slug'] = $this->slugGenerateHelper->slug($data['name']);
            }

            $data = $this->withoutForeignVolume($data);
            $product = Product::create($data);

            $data['product_id'] = $product->id;

            switch ($data['product_type']) {
                case 'bench':
                    Bench::create($data);
                    break;

                case 'pot':
                    Pot::create($data);
                    break;

                case 'urn':
                    Urn::create($data);
                    break;
            }

            if (! empty($data['image'])) {
                $this->imageService->save(
                    images: $data['image'],
                    model: $product,
                    imageData: $data['image_data'] ?? []
                );
            }

            return $product;
        });
    }

    public function update(array $data, Product $product)
    {
        return DB::transaction(function () use ($data, $product) {
            if (empty($data['slug']) && ! empty($data['name'])) {
                $data['slug'] = $this->slugGenerateHelper->slug($data['name']);
            }

            $data['product_type'] = $data['product_type'] ?? $product->product_type;
            $data = $this->withoutForeignVolume($data);
            $product->update($data);

            $productType = $data['product_type'] ?? $product->product_type ?? ($product->pot ? 'pot' : ($product->bench ? 'bench' : null));

            if (! $productType) {
                abort(404, 'Тип продукта не определен');
            }

            // Обновляем специфичные данные в зависимости от типа
            switch ($productType) {
                case 'pot':
                    $pot = $product->pot;
                    if ($pot) {
                        $pot->update($data);
                    }

                    break;

                case 'bench':
                    $bench = $product->bench;
                    if ($bench) {
                        $bench->update($data);
                    }

                    break;

                case 'urn':
                    $product->urn?->update($data);

                    break;

                default:
                    abort(404, 'Неизвестный тип продукта');
            }

            // Обрабатываем новые изображения
            if (! empty($data['image'])) {
                $imageData = $data['image_data'] ?? [];
                $oldImages = collect();
                if ($productType === 'bench') {
                    $oldImages = $product->images()->get();
                    $first = array_key_first($data['image']);
                    $imageData[$first] = ['main_image' => true] + ($imageData[$first] ?? []);
                }

                $this->imageService->save(
                    images: $data['image'],
                    model: $product,
                    imageData: $imageData
                );

                // у скамейки одно фото: новое заменяет старое (спека 031)
                foreach ($oldImages as $oldImage) {
                    $this->imageService->delete($oldImage);
                }
            }

            return $product;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withoutForeignVolume(array $data): array
    {
        if (($data['product_type'] ?? null) === 'pot' || empty($data['data']) || ! is_array($data['data'])) {
            return $data;
        }

        foreach ($data['data'] as $index => $variant) {
            if (is_array($variant)) {
                unset($data['data'][$index]['volume']);
            }
        }

        return $data;
    }

    public function destroy(Product $product): bool
    {
        return DB::transaction(function () use ($product) {
            foreach ($product->images as $image) {
                $this->imageService->delete($image);
            }

            return $product->delete();
        });
    }
}

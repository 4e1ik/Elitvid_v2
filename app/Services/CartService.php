<?php

namespace App\Services;

use App\DTO\PlaceOrderData;
use App\Mail\OrderMail;
use App\Models\Order;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(
        public CartRepository $carts,
        public OrderRepository $orders,
        public ProductRepository $products,
    ) {}

    public function lines(): array
    {
        $items = $this->carts->all();
        if ($items === []) {
            return [];
        }

        $products = $this->products->forCart(array_keys($items));

        $lines = [];
        foreach (array_keys($items) as $id) {
            $product = $products->get($id);
            $available = $product
                && $product->active
                && $product->deleted_at === null
                && in_array($product->product_type, ['bench', 'pot', 'urn', 'plant', 'flower'], true);

            if (! $available) {
                $lines[] = ['product_id' => (int) $id, 'name' => 'Товар недоступен', 'available' => false];

                continue;
            }

            $variants = array_values(array_filter(
                $product->{$product->product_type}->data ?? [],
                fn ($variant) => filled($variant['size'] ?? null) || filled($variant['weight'] ?? null) || filled($variant['price'] ?? null)
            ));
            $image = $product->mainImage();

            $lines[] = [
                'product_id' => (int) $id,
                'name' => $product->name,
                'available' => true,
                'article' => $product->article,
                'image' => $image ? asset('storage/'.str_replace('public/', '', $image->image)) : null,
                'variants' => $variants,
                // у растения размеры L/W/H вместо таблицы вариантов
                'dimensions' => $product->product_type === 'plant' ? ($product->plant?->sizes() ?? []) : [],
                // у цветка — размер одной строкой, если заполнен
                'size' => $product->product_type === 'flower' ? $product->flower?->size : null,
                // колонка, пустая во всех вариантах, не показывается
                'columns' => array_values(array_filter(
                    ['size', 'weight', 'price'],
                    fn ($key) => collect($variants)->contains(fn ($variant) => filled($variant[$key] ?? null))
                )),
            ];
        }

        return $lines;
    }

    public function has(int $productId): bool
    {
        return array_key_exists($productId, $this->carts->all());
    }

    public function add(int $productId): void
    {
        $items = $this->carts->all();
        // количество в корзине не ведём: товар либо есть, либо нет
        $items[$productId] = 1;
        $this->carts->save($items);
    }

    public function changeQuantity(int $productId, int $quantity): void
    {
        $items = $this->carts->all();
        if (! array_key_exists($productId, $items)) {
            return;
        }

        if ($quantity < 1) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $quantity;
        }

        $this->carts->save($items);
    }

    public function clear(): void
    {
        $this->carts->save([]);
    }

    public function place(PlaceOrderData $data): Order
    {
        $lines = $this->lines();
        if ($lines === []) {
            throw ValidationException::withMessages([
                'cart' => 'Корзина пуста.',
            ]);
        }

        foreach ($lines as $line) {
            if (! $line['available']) {
                throw ValidationException::withMessages([
                    'cart' => 'В корзине есть недоступный товар. Уберите его и отправьте заявку снова.',
                ]);
            }
        }

        $stored = [];
        foreach ($lines as $line) {
            $stored[] = [
                'product_id' => $line['product_id'],
                'product_name' => $line['name'],
                'article' => $line['article'],
                'quantity' => 1,
            ];
        }

        $order = $this->orders->create($data, $stored);
        $products = $order->items
            ->pluck('product_name')
            ->implode('; ');

        Log::info(sprintf(
            'Сформирован заказ #%d. Имя: %s. Почта: %s. Телефон: %s. Организация: %s. Комментарий: %s. Товары: %s',
            $order->id,
            $order->name,
            $order->email,
            $order->phone,
            $order->corporation_name ?: '—',
            $order->comment ?: '—',
            $products
        ));

        try {
            // тот же адрес заявок, что в MailController::send — менять в обоих местах
            Mail::to('el_vid@mail.ru')->send(new OrderMail($order));
        } catch (\Throwable $e) {
            // заказ уже сохранён: сбой почты не должен его терять
            Log::error(sprintf('Письмо по заказу #%d не отправлено: %s', $order->id, $e->getMessage()));
            $this->orders->markMailFailed($order);
        }

        $this->clear();

        return $order;
    }
}

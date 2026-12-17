<?php

namespace App\Services;

use App\DTO\PlaceOrderData;
use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\Product;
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

    /**
     * Строки корзины: у кашпо и скамейки только выбранный размер, не весь ряд.
     *
     * @return list<array<string, mixed>>
     */
    public function lines(): array
    {
        $items = $this->items();
        if ($items === []) {
            return [];
        }

        $products = $this->products->forCart(array_keys($items));
        $lines = [];

        foreach ($items as $id => $sizes) {
            $product = $products->get($id);
            $available = $product
                && $product->active
                && $product->deleted_at === null
                && in_array($product->product_type, ['bench', 'pot', 'urn', 'plant', 'flower'], true);

            foreach ($sizes as $size => $qty) {
                if (! $available) {
                    $lines[] = $this->unavailableLine((int) $id, (string) $size, $qty);

                    continue;
                }

                $lines[] = $this->line($product, (string) $size, $qty);
            }
        }

        return $lines;
    }

    public function has(int $productId): bool
    {
        return isset($this->items()[$productId]);
    }

    public function quantity(int $productId, string $size = ''): int
    {
        return $this->items()[$productId][$size] ?? 0;
    }

    /** @return array<string, int> */
    public function quantities(int $productId): array
    {
        return $this->items()[$productId] ?? [];
    }

    public function count(): int
    {
        $count = 0;
        foreach ($this->items() as $sizes) {
            $count += array_sum($sizes);
        }

        return $count;
    }

    /** @return array{quantity: int, count: int, product_id: int, size: string} */
    public function add(int $productId, string $size = ''): array
    {
        $this->guardSize($productId, $size);
        $items = $this->items();
        $next = min(999, ($items[$productId][$size] ?? 0) + 1);
        $items[$productId][$size] = $next;
        $this->saveItems($items);

        return $this->step($productId, $size, $next);
    }

    /** @return array{quantity: int, count: int, product_id: int, size: string} */
    public function changeQuantity(int $productId, int $quantity, ?string $size = null): array
    {
        $items = $this->items();
        $quantity = max(0, min(999, $quantity));

        // без размера запрос со страницы урны и старой кнопки: количество целиком или удаление позиции
        if ($size === null) {
            if ($quantity < 1) {
                unset($items[$productId]);
                $current = 0;
            } else {
                $items[$productId] = ['' => $quantity];
                $current = $quantity;
            }
            $size = '';
        } elseif ($quantity < 1) {
            unset($items[$productId][$size]);
            if (($items[$productId] ?? []) === []) {
                unset($items[$productId]);
            }
            $current = 0;
        } else {
            $this->guardSize($productId, $size);
            $items[$productId][$size] = $quantity;
            $current = $quantity;
        }

        $this->saveItems($items);

        return $this->step($productId, $size, $current);
    }

    public function clear(): void
    {
        $this->saveItems([]);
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
                'product_name' => $this->orderLabel($line),
                'article' => $line['article'],
                'quantity' => $line['quantity'],
            ];
        }

        $order = $this->orders->create($data, $stored);
        $products = $order->items
            ->map(fn ($item) => $item->product_name.' × '.$item->quantity)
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
            // тот же адрес, что MailController::send
            Mail::to('el_vid@mail.ru')->send(new OrderMail($order));
        } catch (\Throwable $e) {
            // заказ уже сохранён: сбой почты не должен его терять
            Log::error(sprintf('Письмо по заказу #%d не отправлено: %s', $order->id, $e->getMessage()));
            $this->orders->markMailFailed($order);
        }

        $this->clear();

        return $order;
    }

    /** @return array<int, array<string, int>> */
    private function items(): array
    {
        $items = [];
        foreach ($this->carts->all() as $id => $value) {
            $id = (int) $id;
            // старая корзина хранила число у товара, без размера
            $sizes = is_array($value) ? $value : ['' => $value];
            foreach ($sizes as $size => $qty) {
                $qty = (int) $qty;
                if ($qty > 0) {
                    $items[$id][(string) $size] = min(999, $qty);
                }
            }
        }

        return $items;
    }

    /** @param  array<int, array<string, int>>  $items */
    private function saveItems(array $items): void
    {
        $stored = [];
        foreach ($items as $id => $sizes) {
            foreach ($sizes as $size => $qty) {
                if ((int) $qty > 0) {
                    $stored[(int) $id][(string) $size] = min(999, (int) $qty);
                }
            }
        }

        $this->carts->save($stored);
    }

    private function guardSize(int $productId, string $size): void
    {
        if ($size === '') {
            return;
        }

        $product = $this->products->forCart([$productId])->get($productId);
        $sizes = collect($product?->{$product?->product_type}?->data ?? [])->pluck('size');
        if (! $sizes->contains($size)) {
            throw ValidationException::withMessages([
                'size' => 'Такого размера нет.',
            ]);
        }
    }

    /** @return array{quantity: int, count: int, product_id: int, size: string} */
    private function step(int $productId, string $size, int $quantity): array
    {
        return [
            'quantity' => $quantity,
            'count' => $this->count(),
            'product_id' => $productId,
            'size' => $size,
        ];
    }

    /** @return array<string, mixed> */
    private function unavailableLine(int $id, string $size, int $qty): array
    {
        return [
            'product_id' => $id,
            'line_size' => $size,
            'name' => 'Товар недоступен',
            'available' => false,
            'quantity' => $qty,
            'article' => null,
            'image' => null,
            'variant' => null,
            'columns' => [],
            'dimensions' => [],
            'flower_size' => null,
            'price' => null,
            'picked_size' => $size !== '' ? $size : null,
        ];
    }

    /** @return array<string, mixed> */
    private function line(Product $product, string $size, int $qty): array
    {
        $type = $product->product_type;
        $variants = array_values(array_filter(
            $product->{$type}?->data ?? [],
            fn ($variant) => filled($variant['size'] ?? null) || filled($variant['weight'] ?? null) || filled($variant['price'] ?? null)
        ));
        $variant = null;
        if ($size !== '') {
            foreach ($variants as $row) {
                if (($row['size'] ?? '') === $size) {
                    $variant = $row;
                    break;
                }
            }
        }

        return [
            'product_id' => (int) $product->id,
            'line_size' => $size,
            'name' => $product->name,
            'available' => true,
            'quantity' => $qty,
            'article' => $product->article,
            'image' => $product->mainImageUrl(),
            'variant' => $variant,
            'picked_size' => $size !== '' ? $size : null,
            'dimensions' => $type === 'plant' ? ($product->plant?->sizes() ?? []) : [],
            'flower_size' => $type === 'flower' ? $product->flower?->size : null,
            'price' => match ($type) {
                'plant' => $product->plant?->price,
                'flower' => $product->flower?->price,
                default => null,
            },
            'columns' => array_values(array_filter(
                ['size', 'weight', 'price'],
                fn ($key) => $variant && filled($variant[$key] ?? null)
            )),
        ];
    }

    /** @param  array<string, mixed>  $line */
    private function orderLabel(array $line): string
    {
        $label = $line['name'];
        if (! empty($line['picked_size'])) {
            $label .= ', '.$line['picked_size'];
        } elseif (! empty($line['flower_size'])) {
            $label .= ', '.$line['flower_size'];
        }

        if (! empty($line['dimensions'])) {
            $bits = [];
            foreach ($line['dimensions'] as $name => $value) {
                $bits[] = $name.' '.$value;
            }
            $label .= ', '.implode(', ', $bits);
        }

        if (filled($line['price'] ?? null)) {
            $label .= ', '.$line['price'];
        }

        return $label;
    }
}

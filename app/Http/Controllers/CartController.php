<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\PlaceOrderRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Services\CartService;

class CartController extends Controller
{
    public function __construct(
        public CartService $cartService,
    ) {}

    public function show()
    {
        $lines = $this->cartService->lines();

        return view('elitvid.site.cart', [
            'lines' => $lines,
            'canOrder' => $lines !== [] && collect($lines)->every(fn ($line) => $line['available']),
        ]);
    }

    public function add(AddToCartRequest $request)
    {
        $step = $this->cartService->add(
            (int) $request->validated('product_id'),
            (string) ($request->validated('size') ?? '')
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Товар добавлен в корзину.',
                ...$step,
            ]);
        }

        return back();
    }

    public function update(UpdateCartRequest $request, int $product)
    {
        $step = $this->cartService->changeQuantity(
            $product,
            (int) $request->validated('quantity'),
            $request->exists('size') ? (string) $request->validated('size') : null
        );

        // кнопки корзины на карточках и в списках шлют фоном и ждут короткий ответ (спека 039)
        if ($request->expectsJson()) {
            return response()->json(['success' => true, ...$step]);
        }

        // карточка товара убирает товар и остаётся на месте; страница корзины возвращается к себе
        return redirect()->to(url()->previous(route('cart.show')));
    }

    public function clear()
    {
        $this->cartService->clear();

        return redirect()->route('cart.show')->with('success', 'Корзина очищена.');
    }

    public function place(PlaceOrderRequest $request)
    {
        $this->cartService->place($request->toData());

        return redirect()->route('thank-you', ['referrer' => route('cart.show')]);
    }
}

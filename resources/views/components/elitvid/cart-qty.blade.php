@props([
    'product',
    'qty' => 0,
    'size' => null,
    'mode' => 'plant',
    'formClass' => '',
    'buttonClass' => 'rd-btn rd-cart-btn',
])

{{-- Размер: иконка и +/−. Растение и цветок: на широком экране «Добавить в корзину», на узком — та же иконка. --}}
@php
    $qty = (int) $qty;
    $in = $qty > 0;
    $isSize = $mode === 'size';
@endphp

<div @class([$formClass, 'rd-qty', 'rd-qty--size' => $isSize, 'is-in' => $in])
    data-cart-step
    data-cart-mode="{{ $mode }}"
    data-product="{{ $product }}"
    data-size="{{ $size ?? '' }}"
    data-qty="{{ $qty }}">
    <form method="post" action="{{ route('cart.update', ['product' => $product]) }}">
        @csrf
        @if ($isSize)
            <input type="hidden" name="size" value="{{ $size }}">
        @endif
        <input type="hidden" name="quantity" value="{{ max(0, $qty - 1) }}" data-qty-input>
        <button class="rd-qty__side" type="submit" data-delta="-1" @disabled($qty < 1) aria-label="Уменьшить количество">−</button>
    </form>

    @if ($isSize)
        <form method="post" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product }}">
            <input type="hidden" name="size" value="{{ $size }}">
            <button class="rd-qty__icon" type="submit" data-delta="1" aria-label="В корзину">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none">
                    <path d="M6 6h15l-1.5 9h-12L6 6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M6 6 5 3H2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    <circle cx="9" cy="20" r="1.4" fill="currentColor"/>
                    <circle cx="18" cy="20" r="1.4" fill="currentColor"/>
                </svg>
                <span class="rd-qty__n" data-qty-label>{{ $in ? $qty : '' }}</span>
            </button>
        </form>
    @else
        <form class="rd-qty__wide" method="post" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product }}">
            <button class="{{ $buttonClass }}" type="submit" data-cart-main data-delta="1" @disabled($in)>
                Добавить в корзину
                <span class="rd-qty__n" data-qty-label>{{ $in ? $qty : '' }}</span>
            </button>
        </form>
        <form class="rd-qty__hand" method="post" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product }}">
            <button class="rd-qty__icon" type="submit" data-delta="1" aria-label="В корзину">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none">
                    <path d="M6 6h15l-1.5 9h-12L6 6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M6 6 5 3H2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    <circle cx="9" cy="20" r="1.4" fill="currentColor"/>
                    <circle cx="18" cy="20" r="1.4" fill="currentColor"/>
                </svg>
                <span class="rd-qty__n" data-qty-label>{{ $in ? $qty : '' }}</span>
            </button>
        </form>
    @endif

    <form method="post" action="{{ route('cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product }}">
        @if ($isSize)
            <input type="hidden" name="size" value="{{ $size }}">
        @endif
        <button class="rd-qty__side" type="submit" data-delta="1" @disabled(! $isSize && ! $in) aria-label="Увеличить количество">+</button>
    </form>
</div>

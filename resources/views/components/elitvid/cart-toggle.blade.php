@props(['product', 'inCart', 'formClass' => '', 'buttonClass', 'removeClass' => '', 'removeLabel' => 'Удалить'])

{{-- Обе формы товара; лишняя скрыта. redesign.js шлёт форму фоном и переключает их у всех кнопок товара
     на странице; без JS и при ошибке — обычная отправка с перезагрузкой (спека 039) --}}
<form class="{{ $formClass }}" method="post" action="{{ route('cart.update', ['product' => $product]) }}" data-cart-product="{{ $product }}" data-cart-action="remove" @unless ($inCart) hidden @endunless>
    @csrf
    <input type="hidden" name="quantity" value="0">
    <button class="{{ trim($buttonClass.' '.$removeClass) }}" type="submit">{{ $removeLabel }}</button>
</form>
<form class="{{ $formClass }}" method="post" action="{{ route('cart.add') }}" data-cart-product="{{ $product }}" data-cart-action="add" @if ($inCart) hidden @endif>
    @csrf
    <input type="hidden" name="product_id" value="{{ $product }}">
    <button class="{{ $buttonClass }}" type="submit">Добавить в корзину</button>
</form>

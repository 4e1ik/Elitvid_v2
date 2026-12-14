@props(['product', 'inCart'])

{{-- Кнопки карточки товара по кадрам «кнопка добавить в корзину» / «кнопка удалить» --}}
@foreach (['', ' submit-application--mobile'] as $variant)
    <div class="submit-application{{ $variant }}">
        <x-elitvid.cart-toggle :product="$product->id" :in-cart="$inCart" button-class="submit-application--button rd-cart-button" />
        <button class="rd-btn rd-btn--accent {{ $variant ? 'open_popup_application1' : 'open_popup_application' }}" type="button">
            Оставить заявку
        </button>
    </div>
@endforeach

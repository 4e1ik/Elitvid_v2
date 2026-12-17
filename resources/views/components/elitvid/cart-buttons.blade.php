@props(['product', 'inCart', 'legacyRequest' => false, 'showCart' => true])

{{-- Кнопки карточки товара. legacyRequest — белая «Оставить заявку», как на кашпо и скамейках до зелёной капсулы.
     На кашпо и скамейках корзина живёт в строке размера, поэтому showCart выключен. --}}
@foreach (['', ' submit-application--mobile'] as $variant)
    <div class="submit-application{{ $variant }}">
        @if ($showCart)
            <x-elitvid.cart-toggle :product="$product->id" :in-cart="$inCart" button-class="submit-application--button rd-cart-button" />
        @endif
        @if ($legacyRequest)
            <button class="submit-application--button {{ $variant ? 'open_popup_application1 submit-application-button--mobile' : 'open_popup_application' }}" type="button">
                Оставить заявку
            </button>
        @else
            <button class="rd-btn rd-btn--accent {{ $variant ? 'open_popup_application1' : 'open_popup_application' }}" type="button">
                Оставить заявку
            </button>
        @endif
    </div>
@endforeach

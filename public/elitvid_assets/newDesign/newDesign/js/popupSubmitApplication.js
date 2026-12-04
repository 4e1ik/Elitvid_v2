let menuBtn = document.querySelector('.open_popup_application');
let menuBtn1 = document.querySelector('.open_popup_application1');
let popup = document.querySelector('.popup_application');
let crossBtn = document.querySelector('.popup__cross_application');

// попап подключают не все страницы (например, /thank_you) — без него обработчики не нужны (спека 020)
if (popup) {
    document.addEventListener('DOMContentLoaded', function () {
        var menuBtn = document.querySelectorAll('.open_popup_application');
        menuBtn.forEach(function (element) {
            element.addEventListener('click', function () {
                popup.style.display = 'block';
                document.body.classList.add('popup-open');
            });
        })
    })

    document.addEventListener('DOMContentLoaded', function () {
        var menuBtn1 = document.querySelectorAll('.open_popup_application1');
        menuBtn1.forEach(function (element) {
            element.addEventListener('click', function () {
                popup.style.display = 'block';
                document.body.classList.add('popup-open');
            });
        })
    })

    crossBtn.onclick = function () {
        popup.style.display = 'none';
        document.body.classList.remove('popup-open');
        document.getElementById('mail_form').reset();
    };

    window.onclick = function (event) {
        // в новом дизайне .popup__body — само окно, закрываем по клику на подложку (спека 004, FR-025)
        if (event.target === popup) {
            popup.style.display = 'none';
            document.body.classList.remove('popup-open');
            document.getElementById('mail_form').reset();
        }
    };
}

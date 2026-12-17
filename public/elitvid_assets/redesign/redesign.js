document.addEventListener("DOMContentLoaded", function () {
    var header = document.querySelector(".rd-header");
    var burger = document.querySelector(".rd-header__burger");
    var contacts = document.querySelector(".rd-header__contacts");
    var contactsToggle = document.querySelector(".rd-header__contacts-toggle");
    var form = document.querySelector(".rd-form");

    function setCartCount(count) {
        count = Number(count) || 0;
        document.querySelectorAll("[data-cart-count]").forEach(function (badge) {
            badge.textContent = String(count);
            badge.hidden = count < 1;
        });
    }

    var plantHand = window.matchMedia("(max-width: 640px)");

    function applyQty(step, qty) {
        qty = Number(qty) || 0;
        var plant = step.getAttribute("data-cart-mode") === "plant";
        var hand = plant && plantHand.matches;
        step.setAttribute("data-qty", String(qty));
        step.classList.toggle("is-in", qty > 0);
        step.querySelectorAll("[data-qty-label]").forEach(function (el) {
            var prefix = el.getAttribute("data-qty-prefix") || "";
            el.textContent = qty > 0 ? prefix + qty : "";
        });
        var input = step.querySelector("[data-qty-input]");
        if (input) {
            input.value = String(Math.max(0, qty - 1));
        }
        step.querySelectorAll("[data-delta='-1']").forEach(function (btn) {
            btn.disabled = qty < 1;
        });
        step.querySelectorAll(".rd-qty__side[data-delta='1']").forEach(function (btn) {
            btn.disabled = plant && !hand && qty < 1;
        });
        var main = step.querySelector("[data-cart-main]");
        if (main) {
            main.disabled = !hand && qty > 0;
        }
    }

    function syncPlantHands() {
        document.querySelectorAll("[data-cart-step][data-cart-mode='plant']").forEach(function (step) {
            applyQty(step, step.getAttribute("data-qty"));
        });
    }

    syncPlantHands();
    plantHand.addEventListener("change", syncPlantHands);

    if (burger && header) {
        var nav = header.querySelector(".rd-header__nav");
        var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

        burger.addEventListener("click", function () {
            if (!header.classList.contains("is-open")) {
                header.classList.add("is-open");
                return;
            }
            if (reduceMotion.matches || !nav) {
                header.classList.remove("is-open");
                return;
            }
            // меню остаётся раскрытым, пока не доиграет анимация сворачивания
            header.classList.add("is-closing");
            nav.addEventListener("animationend", function done(event) {
                if (event.target !== nav) {
                    return; // анимация пунктов меню всплывает сюда же
                }
                nav.removeEventListener("animationend", done);
                header.classList.remove("is-open", "is-closing");
            });
        });
    }

    if (contactsToggle && contacts) {
        contactsToggle.addEventListener("click", function (event) {
            event.stopPropagation();
            contacts.classList.toggle("is-open");
        });
    }

    document.addEventListener("click", function (event) {
        if (contacts && !contacts.contains(event.target)) {
            contacts.classList.remove("is-open");
        }
        if (form && event.target === form) {
            form.classList.remove("is-open");
        }
    });

    document.querySelectorAll(".open_popup_application, .open_popup_application1").forEach(function (button) {
        button.addEventListener("click", function () {
            if (form) {
                form.classList.add("is-open");
            }
        });
    });

    // выбор кода страны в стиле сайта; системный select скрыт и хранит отправляемое значение
    document.querySelectorAll('select[name="country"]').forEach(function (select) {
        var button = select.parentElement.querySelector(".rd-phone-code");
        var list = select.parentElement.querySelector(".rd-phone-list");
        if (!button || !list) {
            return;
        }
        var label = function (option) {
            var parts = option.textContent.trim().split(/\s+/);
            return [parts[0], parts.slice(1).join(" ").replace("+", "+ ")];
        };
        var fill = function (target, option) {
            var text = label(option);
            var flag = document.createElement("span");
            flag.textContent = text[0];
            var code = document.createElement("span");
            code.textContent = text[1];
            target.replaceChildren(flag, code);
        };
        var items = Array.prototype.filter.call(select.options, function (option) {
            return !option.disabled;
        }).map(function (option) {
            var item = document.createElement("li");
            item.setAttribute("role", "option");
            item.tabIndex = -1;
            fill(item, option);
            item.addEventListener("click", function () {
                choose(option);
            });
            list.appendChild(item);
            return { item: item, option: option };
        });
        var render = function () {
            var current = select.options[select.selectedIndex];
            fill(button, current);
            items.forEach(function (entry) {
                entry.item.setAttribute("aria-selected", entry.option === current ? "true" : "false");
            });
        };
        var close = function () {
            list.hidden = true;
            button.setAttribute("aria-expanded", "false");
        };
        var open = function () {
            list.hidden = false;
            button.setAttribute("aria-expanded", "true");
            var selected = list.querySelector('[aria-selected="true"]') || list.firstElementChild;
            if (selected) {
                selected.focus();
            }
        };
        var choose = function (option) {
            select.value = option.value;
            select.dispatchEvent(new Event("change"));
            close();
            button.focus();
        };
        button.addEventListener("click", function (event) {
            event.stopPropagation();
            list.hidden ? open() : close();
        });
        list.addEventListener("keydown", function (event) {
            var index = items.findIndex(function (entry) { return entry.item === document.activeElement; });
            if (event.key === "Escape") {
                close();
                button.focus();
            } else if (event.key === "ArrowDown" || event.key === "ArrowUp") {
                event.preventDefault();
                var next = items[(index + (event.key === "ArrowDown" ? 1 : items.length - 1)) % items.length];
                next.item.focus();
            } else if ((event.key === "Enter" || event.key === " ") && index > -1) {
                event.preventDefault();
                choose(items[index].option);
            }
        });
        document.addEventListener("click", function (event) {
            if (!list.hidden && !list.contains(event.target)) {
                close();
            }
        });
        select.addEventListener("change", render);
        render();
    });

    // «Цветы»: строка — группа, стрелки листают виды; клик по фото — попап (спека 038)
    var flowerRows = document.querySelectorAll("[data-flower-group]");
    if (flowerRows.length) {
        var popup = document.querySelector(".rd-flower-popup");
        var popupImg = popup.querySelector(".rd-flower-popup__img");
        var popupBody = popup.querySelector(".rd-flower-popup__body");
        var popupArrows = popup.querySelectorAll(".rd-flower__arrow");
        var current = null;
        var storeKey = "rd-flowers-view";

        var variants = function (row) {
            return row.querySelectorAll(".rd-flower__variant");
        };
        var shownIndex = function (row) {
            return Array.prototype.findIndex.call(variants(row), function (v) { return !v.hidden; });
        };
        var renderPopup = function () {
            var variant = variants(current)[shownIndex(current)];
            var img = variant.querySelector("img");
            popupImg.src = img.currentSrc || img.src;
            popupImg.alt = img.alt;
            var parts = [variant.querySelector(".rd-plant__info")].concat(Array.prototype.slice.call(variant.querySelectorAll(".rd-plant__cart")));
            popupBody.replaceChildren.apply(popupBody, parts.map(function (part) { return part.cloneNode(true); }));
            popupArrows.forEach(function (arrow) { arrow.hidden = variants(current).length < 2; });
        };
        var show = function (row, index) {
            var list = variants(row);
            var next = (index + list.length) % list.length;
            list.forEach(function (v, i) { v.hidden = i !== next; });
            if (row === current) {
                renderPopup();
            }
        };
        var closePopup = function () {
            popup.hidden = true;
            popup.classList.remove("is-open");
            if (current) {
                current.querySelector(".rd-flower__variant:not([hidden]) .rd-flower__photo").focus();
            }
            current = null;
        };

        // после корзины страница перезагружается: вернуть каждую строку на её вид и прокрутить к нажатой
        var saved = null;
        try { saved = JSON.parse(sessionStorage.getItem(storeKey)); } catch (e) {}
        sessionStorage.removeItem(storeKey);
        flowerRows.forEach(function (row) {
            var id = row.getAttribute("data-flower-group");
            if (saved && saved.views && saved.views[id]) {
                show(row, saved.views[id]);
            }
            if (saved && saved.row === id) {
                row.scrollIntoView({ block: "center" });
            }
            row.querySelectorAll(".rd-flower__arrow").forEach(function (arrow) {
                arrow.addEventListener("click", function () {
                    show(row, shownIndex(row) + Number(arrow.getAttribute("data-step")));
                });
            });
            row.querySelectorAll(".rd-flower__photo").forEach(function (photo) {
                photo.addEventListener("click", function () {
                    current = row;
                    renderPopup();
                    popup.hidden = false;
                    popup.classList.add("is-open");
                    popupArrows[1].focus();
                });
            });
        });
        popupArrows.forEach(function (arrow) {
            arrow.addEventListener("click", function () {
                show(current, shownIndex(current) + Number(arrow.getAttribute("data-step")));
            });
        });
        popup.addEventListener("click", function (event) {
            if (event.target === popup) {
                closePopup();
            }
        });
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && current) {
                closePopup();
            }
        });
        document.addEventListener("submit", function (event) {
            var row = event.target.closest("[data-flower-group]") || current;
            if (!row || !event.target.classList.contains("rd-plant__cart")) {
                return;
            }
            var views = {};
            flowerRows.forEach(function (r) { views[r.getAttribute("data-flower-group")] = shownIndex(r); });
            sessionStorage.setItem(storeKey, JSON.stringify({ views: views, row: row.getAttribute("data-flower-group") }));
        });
    }

    // Кнопки корзины: форма уходит фоном, у всех форм товара на странице меняется видимая (спека 039).
    // Ответ не 2xx или нет сети — обычная отправка, посетитель видит ответ сервера, как раньше.
    document.addEventListener("submit", function (event) {
        var form = event.target;
        if (!form.hasAttribute || !form.hasAttribute("data-cart-product") || !window.fetch) {
            return;
        }
        event.preventDefault();
        if (form.getAttribute("aria-busy") === "true") {
            return;
        }
        form.setAttribute("aria-busy", "true");
        var product = form.getAttribute("data-cart-product");
        var added = form.getAttribute("data-cart-action") === "add";
        fetch(form.action, {
            method: "POST",
            body: new FormData(form),
            headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
            credentials: "same-origin"
        }).then(function (response) {
            if (!response.ok) {
                throw new Error(String(response.status));
            }
            form.removeAttribute("aria-busy");
            sessionStorage.removeItem("rd-flowers-view"); // перезагрузки не будет — возврат к виду «Цветов» не нужен
            document.querySelectorAll('form[data-cart-product="' + product + '"]').forEach(function (other) {
                other.hidden = (other.getAttribute("data-cart-action") === "add") === added;
            });
            var next = form.parentElement.querySelector('form[data-cart-product="' + product + '"]:not([hidden]) button');
            if (next) {
                next.focus();
            }
        }).catch(function () {
            form.removeAttribute("aria-busy");
            HTMLFormElement.prototype.submit.call(form);
        });
    });

    // +/− и иконка корзины: сервер прибавляет или ставит количество и отдаёт новое число и общий счётчик.
    document.addEventListener("submit", function (event) {
        var submitted = event.target;
        var step = submitted.closest && submitted.closest("[data-cart-step]");
        if (!step || !window.fetch) {
            return;
        }
        event.preventDefault();
        if (step.getAttribute("aria-busy") === "true") {
            return;
        }
        step.setAttribute("aria-busy", "true");
        fetch(submitted.action, {
            method: "POST",
            body: new FormData(submitted),
            headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
            credentials: "same-origin"
        }).then(function (response) {
            if (!response.ok) {
                throw new Error(String(response.status));
            }
            return response.json();
        }).then(function (data) {
            step.removeAttribute("aria-busy");
            var product = String(data.product_id);
            var size = data.size || "";
            document.querySelectorAll("[data-cart-step]").forEach(function (other) {
                if (other.getAttribute("data-product") === product && (other.getAttribute("data-size") || "") === size) {
                    applyQty(other, data.quantity);
                }
            });
            setCartCount(data.count);
        }).catch(function () {
            step.removeAttribute("aria-busy");
            HTMLFormElement.prototype.submit.call(submitted);
        });
    });

    function replaceCartSection() {
        return fetch(location.pathname + location.search, {
            credentials: "same-origin",
            headers: { "X-Requested-With": "XMLHttpRequest" }
        }).then(function (response) {
            if (!response.ok) {
                throw new Error(String(response.status));
            }
            return response.text();
        }).then(function (html) {
            var page = new DOMParser().parseFromString(html, "text/html");
            var fresh = page.querySelector("section.cart-page");
            var old = document.querySelector("section.cart-page");
            if (!fresh || !old) {
                throw new Error("no cart");
            }
            old.replaceWith(fresh);
            if (fresh.hasAttribute("data-cart-total")) {
                setCartCount(fresh.getAttribute("data-cart-total"));
            }
        });
    }

    // «−», «+» и «Удалить» меняют только строку. Вся страница не перезагружается.
    document.addEventListener("submit", function (event) {
        var form = event.target;
        if (!form.hasAttribute || !form.hasAttribute("data-cart-live") || !window.fetch) {
            return;
        }
        event.preventDefault();
        event.stopImmediatePropagation();
        var line = form.closest("[data-cart-line]");
        if (!line || line.getAttribute("aria-busy") === "true") {
            return;
        }
        line.setAttribute("aria-busy", "true");
        fetch(form.action, {
            method: "POST",
            body: new FormData(form),
            headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
            credentials: "same-origin"
        }).then(function (response) {
            if (!response.ok) {
                throw new Error(String(response.status));
            }
            return response.json();
        }).then(function (data) {
            line.removeAttribute("aria-busy");
            setCartCount(data.count);
            var qty = Number(data.quantity) || 0;
            if (qty < 1) {
                var hadOrder = !!document.querySelector(".open-order");
                line.remove();
                if (!document.querySelector("[data-cart-line]") || !hadOrder) {
                    replaceCartSection();
                }
                return;
            }
            var label = line.querySelector("[data-line-qty]");
            if (label) {
                label.textContent = qty + " шт.";
            }
            var minus = line.querySelector("[data-line-minus]");
            if (minus) {
                minus.value = String(Math.max(0, qty - 1));
            }
        }).catch(function () {
            line.removeAttribute("aria-busy");
        });
    });

    // «Очистить корзину»: сервер отвечает переходом на корзину, свежий блок встаёт на место старого.
    document.addEventListener("submit", function (event) {
        var form = event.target;
        if (!form.hasAttribute || !form.hasAttribute("data-cart-refresh") || !window.fetch || !window.DOMParser) {
            return;
        }
        event.preventDefault();
        if (form.getAttribute("aria-busy") === "true") {
            return;
        }
        form.setAttribute("aria-busy", "true");
        var cartUrl = new URL(form.getAttribute("data-cart-refresh"), location.href);
        fetch(form.action, { method: "POST", body: new FormData(form), credentials: "same-origin" })
            .then(function (response) {
                if (!response.ok || new URL(response.url).pathname !== cartUrl.pathname) {
                    throw new Error(String(response.status));
                }
                return response.text();
            })
            .then(function (html) {
                var page = new DOMParser().parseFromString(html, "text/html");
                var fresh = page.querySelector("section.cart-page");
                var old = document.querySelector("section.cart-page");
                if (!fresh || !old) {
                    throw new Error("no cart");
                }
                old.replaceWith(fresh);
                if (fresh.hasAttribute("data-cart-total")) {
                    setCartCount(fresh.getAttribute("data-cart-total"));
                }
                var next = fresh.querySelector(".cart-page__remove button, .cart-page__cta");
                if (next) {
                    next.focus();
                }
            })
            .catch(function () {
                form.removeAttribute("aria-busy");
            });
    });

    document.querySelectorAll("[data-rd-close]").forEach(function (button) {
        button.addEventListener("click", function () {
            if (form) {
                form.classList.remove("is-open");
            }
        });
    });
});

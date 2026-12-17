<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Заказ #{{ $order->id }}</title>
</head>
<body style="margin:0;padding:24px;background:#ffffff;color:#1a1b20;font-family:Arial,sans-serif;font-size:16px;line-height:1.45;">
    <h1 style="margin:0 0 16px;font-size:20px;font-weight:600;">Заказ из корзины #{{ $order->id }}</h1>
    <ul style="margin:0 0 20px;padding-left:20px;">
        <li>Имя: {{ $order->name }}</li>
        <li>Почта: {{ $order->email }}</li>
        <li>Телефон: {{ $order->phone }}</li>
        <li>Организация: {{ $order->corporation_name ?: '—' }}</li>
        <li>Комментарий: {{ $order->comment ?: '—' }}</li>
    </ul>
    <p style="margin:0 0 8px;font-weight:600;">Товары:</p>
    <ol style="margin:0;padding-left:20px;">
        @foreach ($order->items as $item)
            <li>
                {{ $item->product_name }}@if ($item->article) (арт. {{ $item->article }})@endif
                — {{ $item->quantity }} шт.
            </li>
        @endforeach
    </ol>
</body>
</html>

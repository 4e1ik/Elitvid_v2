<?php

namespace App\Jobs;

use App\Mail\OrderMail;
use App\Models\Order;
use App\Repositories\OrderRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Order $order,
    ) {}

    public function handle(OrderRepository $orders): void
    {
        $order = $this->order->load('items');

        try {
            Mail::to('el_vid@mail.ru')->send(new OrderMail($order));
        } catch (\Throwable $e) {
            Log::error(sprintf('Письмо по заказу #%d не отправлено: %s', $order->id, $e->getMessage()));
            $orders->markMailFailed($order);
        }
    }
}

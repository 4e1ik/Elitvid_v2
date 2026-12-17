<?php

namespace App\Jobs;

use App\Mail\FeedbackMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendFeedbackMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @param  array<string, mixed>  $data */
    public function __construct(
        public array $data,
    ) {}

    public function handle(): void
    {
        try {
            Mail::to('el_vid@mail.ru')->send(new FeedbackMail($this->data));
        } catch (\Throwable $e) {
            Log::error('Письмо заявки не отправлено: '.$e->getMessage());
        }
    }
}

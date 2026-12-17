<?php

namespace App\Http\Controllers;

use App\Helpers\WebResponse;
use App\Http\Requests\MailRequest;
use App\Jobs\SendFeedbackMail;
use App\Models\Mail as ModelMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MailController extends Controller
{
    public function send(MailRequest $mailRequest)
    {
        try {
            $data = $mailRequest->all();

            if ($mailRequest->hasFile('file')) {
                $name = $mailRequest->file('file')->getClientOriginalName();
                // закрытый диск и случайная папка: адрес не угадать, исходное имя остаётся (спека 041)
                $data['file'] = Storage::disk('local')->putFileAs('files/'.Str::random(40), $mailRequest->file('file'), $name);
            } else {
                unset($data['file']);
            }

            ModelMail::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['country'].$data['phone'],
                'corporation_name' => $data['name_corp'] ?? '',
                'message' => $data['textarea'] ?? '',
                'file' => $data['file'] ?? '',
            ]);

            // письмо уходит после ответа, страница «спасибо» не ждёт почту
            SendFeedbackMail::dispatch($data)->afterResponse();

            return WebResponse::success(response()->json([
                'success' => true,
                'message' => 'Письмо успешно отправлено!',
            ]));
        } catch (\Exception $e) {
            return WebResponse::error($e, false);
        }
    }
}

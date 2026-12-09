<?php

namespace App\Services;

use App\Models\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MailAttachmentDownloader
{
    /**
     * Файл заявки с закрытого диска под исходным именем (спека 041).
     */
    public function download(Mail $mail): StreamedResponse
    {
        $disk = Storage::disk('local');

        abort_if(! $mail->file || ! $disk->exists($mail->file), 404);

        return $disk->download($mail->file, basename($mail->file));
    }
}

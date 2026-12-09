<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Файлы заявок с публичного диска (nginx отдаёт их без входа) — на закрытый, в случайную папку
 * с исходным именем; пути в mails обновляются (спека 041, research R2). Повторный запуск ничего не делает.
 */
class SecureMailFiles extends Command
{
    protected $signature = 'mails:secure-files';

    protected $description = 'Переносит файлы заявок с публичного диска на закрытый';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $local = Storage::disk('local');
        $moved = 0;

        foreach ($public->allFiles('files') as $old) {
            $new = 'files/'.Str::random(40).'/'.basename($old);

            $local->writeStream($new, $public->readStream($old));
            DB::table('mails')->where('file', $old)->update(['file' => $new]);
            $public->delete($old);
            $moved++;
        }

        $this->info("Перенесено файлов: {$moved}");

        return self::SUCCESS;
    }
}

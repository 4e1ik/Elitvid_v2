<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Спека 018: цветок — товар products (product_type = flower) с необязательным размером-текстом.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flowers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->unique()->constrained('products')->cascadeOnDelete();
            $table->string('size', 100)->nullable();
            $table->timestamps();
        });

        // текст и галерея страницы правятся в «Контенте страниц»
        DB::table('page_contents')->insertOrIgnore([
            'page' => 'flowers',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('page_contents')->where('page', 'flowers')->delete();
        Schema::dropIfExists('flowers');
    }
};

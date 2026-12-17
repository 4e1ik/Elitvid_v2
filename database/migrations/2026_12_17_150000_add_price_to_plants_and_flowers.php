<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Необязательная цена растения и цветка. Пустая на сайте не показывается.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            $table->string('price', 100)->nullable()->after('height');
        });
        Schema::table('flowers', function (Blueprint $table) {
            $table->string('price', 100)->nullable()->after('size');
        });
    }

    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            $table->dropColumn('price');
        });
        Schema::table('flowers', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};

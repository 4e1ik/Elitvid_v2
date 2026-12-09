<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Шапка и плитка страницы сайта из админки (спека 040)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_contents', function (Blueprint $table) {
            $table->string('menu_name')->nullable()->after('page');
            $table->text('subtitle')->nullable()->after('page');
            $table->text('title')->nullable()->after('page');
        });
    }

    public function down(): void
    {
        Schema::table('page_contents', function (Blueprint $table) {
            $table->dropColumn(['title', 'subtitle', 'menu_name']);
        });
    }
};

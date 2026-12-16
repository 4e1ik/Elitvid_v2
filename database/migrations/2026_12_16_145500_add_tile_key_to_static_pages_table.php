<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ключ плитки не меняется вместе со slug, поэтому ссылки находят страницу после смены адреса.
     */
    public function up(): void
    {
        Schema::table('static_pages', function (Blueprint $table) {
            $table->string('tile_key')->nullable()->unique()->after('slug');
        });

        foreach (['kamennye-rotondy-kolonny', 'kamennye-navesy-i-parklety', 'stolby-i-nakryvki-iz-kamnya'] as $key) {
            DB::table('static_pages')->where('slug', $key)->whereNull('tile_key')->update(['tile_key' => $key]);
        }
    }

    public function down(): void
    {
        Schema::table('static_pages', function (Blueprint $table) {
            $table->dropUnique(['tile_key']);
            $table->dropColumn('tile_key');
        });
    }
};

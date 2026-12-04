<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('article', 50)->nullable()->after('name');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('article', 50)->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('article');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('article');
        });
    }
};

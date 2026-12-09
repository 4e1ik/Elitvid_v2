<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Спека 038: строка «Цветов» — группа, цветы — её виды. Непустую группу база удалить не даст.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flower_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('flowers', function (Blueprint $table) {
            $table->foreignId('flower_group_id')->nullable()->after('product_id')->constrained('flower_groups')->restrictOnDelete();
        });

        // уже заведённые цветы остаются каждый своей строкой: группа с его названием
        $flowers = DB::table('flowers')->join('products', 'products.id', '=', 'flowers.product_id')
            ->orderBy('flowers.id')->get(['flowers.id', 'products.name']);
        foreach ($flowers as $flower) {
            $groupId = DB::table('flower_groups')->insertGetId(['name' => $flower->name, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('flowers')->where('id', $flower->id)->update(['flower_group_id' => $groupId]);
        }

        Schema::table('flowers', function (Blueprint $table) {
            $table->foreignId('flower_group_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('flowers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('flower_group_id');
        });
        Schema::dropIfExists('flower_groups');
    }
};

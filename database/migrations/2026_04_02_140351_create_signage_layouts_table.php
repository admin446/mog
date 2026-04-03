<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signage_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('版型名稱 (如：預設直式版型)');
            $table->string('resolution')->default('1080x1920')->comment('解析度基準');
            $table->json('schema')->comment('區塊座標定義 JSON [x, y, w, h, type]');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signage_layouts');
    }
};

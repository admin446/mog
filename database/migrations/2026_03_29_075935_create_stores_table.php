<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('店名或分店名稱');
            $table->string('branch_code')->unique()->nullable()->comment('分店代號');
            $table->string('phone')->nullable()->comment('聯絡電話');
            $table->string('address')->nullable()->comment('實體地址');
            $table->text('description')->nullable()->comment('店家簡介或營業時間');
            $table->string('image_path')->nullable()->comment('店家外觀圖片');
            $table->boolean('is_active')->default(true)->comment('是否營業中');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};

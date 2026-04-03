<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            // 一個會員只能有一個錢包
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            // unsignedInteger 確保餘額絕對不可能在資料庫層面掉到 0 以下
            $table->unsignedInteger('balance')->default(0)->comment('目前點數餘額');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};

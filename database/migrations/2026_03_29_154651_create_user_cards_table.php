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
    Schema::create('user_cards', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // 關聯至會員
        $table->string('uid', 16)->nullable()->unique()->comment('讀卡機 16 進位 UID');
        $table->string('access_code', 20)->nullable()->unique()->comment('卡面 20 位數字');
        $table->string('name')->nullable()->comment('玩家自訂卡片名稱 (如: 遊戲專用卡)');
        $table->integer('balance')->default(0);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_cards');
    }
};

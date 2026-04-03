<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained('wallets')->cascadeOnDelete();

            // 異動類型：top_up(增加), deduct(扣除)
            $table->string('type', 30)->comment('異動類型');

            // 記錄點數來源通路
            $table->string('channel', 50)->comment('來源通路 (cash_machine, serial_code, manager_bonus, online_store...)');

            $table->integer('amount')->comment('異動點數數量');
            $table->unsignedInteger('balance_before')->comment('異動前餘額');
            $table->unsignedInteger('balance_after')->comment('異動後餘額');

            // 可綁定特定的實體 (例如：綁定某張訂單、某個序號物件)
            $table->nullableMorphs('reference');

            $table->string('description')->comment('交易描述說明');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_logs');
    }
};

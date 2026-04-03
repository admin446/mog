<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_serial_codes', function (Blueprint $table) {
            $table->id();
            // 序號代碼，加上唯一索引加速查詢
            $table->string('code', 50)->unique()->comment('兌換序號');
            $table->unsignedInteger('points')->comment('可兌換點數');

            // 狀態與使用紀錄
            $table->boolean('is_used')->default(false)->comment('是否已被使用');
            $table->foreignId('used_by')->nullable()->constrained('users')->comment('兌換人');
            $table->timestamp('used_at')->nullable()->comment('兌換時間');

            $table->timestamp('expires_at')->nullable()->comment('使用期限 (null為無期限)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_serial_codes');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            // 允許 null：新設備配對前處於未指派狀態
            $table->foreignId('group_id')->nullable()->constrained('device_groups')->nullOnDelete();
            $table->string('name')->nullable()->comment('設備自訂名稱');
            $table->string('pairing_code', 8)->unique()->comment('配對短碼');
            $table->boolean('is_online')->default(false)->comment('連線狀態');
            $table->timestamp('last_heartbeat_at')->nullable()->comment('最後心跳時間');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->comment('通報人');

            $table->string('device_name')->comment('故障設備名稱');
            $table->text('description')->comment('損壞狀況描述');
            $table->string('image_path')->nullable()->comment('故障現場照片');

            // 狀態機：pending (待處理), processing (處理中), completed (已完修), rejected (退回/不處理)
            $table->string('status', 20)->default('pending')->comment('報修處理狀態');

            $table->text('admin_note')->nullable()->comment('總部/維修人員備註');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_requests');
    }
};

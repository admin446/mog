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
        Schema::create('signage_schedules', function (Blueprint $table) {
            $table->id();

            // 排程基礎資訊
            $table->string('name')->comment('排程名稱');
            $table->boolean('is_active')->default(true)->comment('是否啟用');

            // 決定要播什麼 (關聯到看板版型)
            $table->foreignId('layout_id')->constrained('signage_layouts')->cascadeOnDelete();

            // 決定要播給誰 (多型關聯：可綁定 Device 或 DeviceGroup)
            // 會自動產生 schedulable_type (字串) 與 schedulable_id (整數)
            $table->morphs('schedulable');

            // 決定優先級別 (10=緊急, 20=當日, 30=預約, 40=週期, 50=預設)
            $table->unsignedTinyInteger('priority')->index()->comment('優先級別');

            // 決定什麼時候播 (時間控制)
            $table->date('start_date')->nullable()->comment('開始日期');
            $table->date('end_date')->nullable()->comment('結束日期');
            $table->time('start_time')->nullable()->comment('開始時間');
            $table->time('end_time')->nullable()->comment('結束時間');

            // 儲存星期幾的 JSON，例如 ["1", "2", "3"] 代表週一至週三
            $table->json('weekdays')->nullable()->comment('適用星期幾');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signage_schedules');
    }
};

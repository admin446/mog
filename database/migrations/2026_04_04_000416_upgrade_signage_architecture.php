<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. 為設備增加基礎層 (Baseline) 屬性
        Schema::table('devices', function (Blueprint $table) {
            $table->foreignId('default_layout_id')->nullable()->constrained('signage_layouts')->nullOnDelete();
            // 存放各區塊預設內容，例如 {"region_A": "video.mp4", "region_B": "text:歡迎光臨"}
            $table->json('default_content')->nullable();
        });

        // 2. 為群組也增加基礎層 (可選，作為群組下設備的預設值)
        Schema::table('device_groups', function (Blueprint $table) {
            $table->foreignId('default_layout_id')->nullable()->constrained('signage_layouts')->nullOnDelete();
            $table->json('default_content')->nullable();
        });

        // 3. 改造排程表 (Schedule Overrides)
        Schema::table('signage_schedules', function (Blueprint $table) {
            // 放寬 layout_id，因為如果是「延用預設版型 (局部換)」，就不需要綁定新版型
            $table->dropForeign(['layout_id']);
            $table->unsignedBigInteger('layout_id')->nullable()->change();
            $table->foreign('layout_id')->references('id')->on('signage_layouts')->cascadeOnDelete();

            // 新增覆蓋模式：'override_layout' (全換) 或 'inherit_layout' (局部換)
            $table->string('layout_mode')->default('override_layout')->after('is_active');

            // 存放覆蓋的內容，例如 {"region_B": "text:開會通知"} (A區沒寫代表向下繼承)
            $table->json('region_overrides')->nullable()->after('layout_id');
        });
    }

    public function down(): void
    {
        // ... (復原邏輯)
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('等級名稱 (例如：VIP, VVIP)');
            $table->unsignedInteger('requirement_points')->default(0)->comment('達成門檻 (所需累積點數或消費額)');
            $table->string('color_code', 20)->default('bg-blue')->comment('Tabler Badge 視覺色標 (例如：bg-red, bg-purple)');
            $table->timestamps();

            // 加上索引以加速查詢
            $table->index('requirement_points');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};

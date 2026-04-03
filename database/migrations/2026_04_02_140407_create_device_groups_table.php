<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_groups', function (Blueprint $table) {
            $table->id();
            // 允許 null：代表跨店的全域群組（如：全台週年慶群組）
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            // 限制刪除：若版型仍有群組使用中，禁止刪除該版型
            $table->foreignId('layout_id')->constrained('signage_layouts')->restrictOnDelete();
            $table->string('name')->comment('群組名稱');
            $table->text('description')->nullable()->comment('群組描述');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_groups');
    }
};

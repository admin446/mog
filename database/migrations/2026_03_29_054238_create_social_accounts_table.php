<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('provider')->comment('google 或 discord');
            $table->string('provider_id')->comment('第三方平台的使用者 ID');
            $table->string('provider_avatar')->nullable()->comment('第三方平台的頭像網址');
            $table->timestamps();

            // 確保同一個平台，同一個 ID 只能綁定一次
            $table->unique(['provider', 'provider_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};

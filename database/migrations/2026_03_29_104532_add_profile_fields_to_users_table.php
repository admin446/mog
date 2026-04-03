<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 新增手機號碼 (預留給未來 SMS 認證)
            $table->string('phone', 50)->nullable()->comment('手機號碼')->after('email');

            // 以下為上一回合規劃的詳細資料欄位
            $table->string('real_name')->nullable()->comment('真實姓名')->after('phone');
            $table->string('gender', 20)->nullable()->comment('性別 (male/female/other)')->after('real_name');
            $table->date('birthday')->nullable()->comment('生日')->after('gender');
            $table->string('country', 50)->nullable()->comment('國家')->after('birthday');
            $table->string('zip_code', 20)->nullable()->comment('郵遞區號')->after('country');
            $table->string('address')->nullable()->comment('聯絡地址')->after('zip_code');
            $table->string('school')->nullable()->comment('就讀學校')->after('address');
            $table->json('social_links')->nullable()->comment('社群連結')->after('school');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'real_name', 'gender', 'birthday',
                'country', 'zip_code', 'address', 'school', 'social_links'
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->after('account_no');
            $table->string('branch_code')->nullable()->after('bank_name');
            $table->decimal('opening_balance', 15, 2)->default(0)->after('branch_code');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'branch_code', 'opening_balance']);
            $table->dropSoftDeletes();
        });
    }
};

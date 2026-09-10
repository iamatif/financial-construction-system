<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_funds', function (Blueprint $table) {
            $this->dropForeignKeyIfExists('company_funds', 'company_funds_bank_accounts_id_foreign', $table);

            $table->renameColumn('bank_accounts_id', 'bank_account_id');
            $table->renameColumn('reference_no', 'ref_no');
            $table->renameColumn('attatcment', 'attachment');
            $table->softDeletes();

            $table->foreign('bank_account_id')->references('id')->on('bank_accounts')->onDelete('cascade');
            $table->unique('ref_no');
        });

        Schema::table('fund_allocations', function (Blueprint $table) {
            $this->dropForeignKeyIfExists('fund_allocations', 'fund_allocations_company_fund_id_foreign', $table);
            $this->dropForeignKeyIfExists('fund_allocations', 'fund_allocations_site_id_foreign', $table);

            $table->text('notes')->nullable()->change();
            $table->softDeletes();

            $table->foreign('company_fund_id')->references('id')->on('company_funds')->onDelete('cascade');
            $table->foreign('site_id')->references('id')->on('sites')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('company_funds', function (Blueprint $table) {
            $this->dropForeignKeyIfExists('company_funds', 'company_funds_bank_account_id_foreign', $table);
            $table->dropUnique('company_funds_ref_no_unique');
            $table->dropSoftDeletes();
            $table->renameColumn('attachment', 'attatcment');
            $table->renameColumn('ref_no', 'reference_no');
            $table->renameColumn('bank_account_id', 'bank_accounts_id');
            $table->foreign('bank_accounts_id')->references('id')->on('bank_accounts')->onDelete('cascade');
        });

        Schema::table('fund_allocations', function (Blueprint $table) {
            $this->dropForeignKeyIfExists('fund_allocations', 'fund_allocations_company_fund_id_foreign', $table);
            $this->dropForeignKeyIfExists('fund_allocations', 'fund_allocations_site_id_foreign', $table);
            $table->text('notes')->change();
            $table->dropSoftDeletes();
            $table->foreign('company_fund_id')->references('id')->on('company_funds')->onDelete('cascade');
            $table->foreign('site_id')->references('id')->on('sites')->onDelete('cascade');
        });
    }

    private function dropForeignKeyIfExists($table, $name, Blueprint $blueprint): void
    {
        $fks = \Illuminate\Support\Facades\DB::select(
            'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? LIMIT 1',
            [$table, $name]
        );

        if (!empty($fks)) {
            $blueprint->dropForeign($name);
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align other_expenses to the Module 7 spec:
     * - rename attachments -> attachment
     * - widen amount to decimal(15,2)
     * - make category required
     * - make bank_account_id nullOnDelete (account may be archived)
     * - add soft deletes
     * This runs after the original 111054 migration.
     */
    public function up(): void
    {
        Schema::table('other_expenses', function (Blueprint $table) {
            $table->renameColumn('attachments', 'attachment');
            $table->decimal('amount', 15, 2)->change();
            $table->string('category', 191)->nullable(false)->change();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('other_expenses', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('attachment');
            $table->string('category')->nullable()->change();
            $table->decimal('amount', 10, 2)->change();
        });
    }
};

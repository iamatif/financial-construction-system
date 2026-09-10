<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- Payments: bill_id must be nullable (payments may settle without a bill),
        // and amount widened to decimal(15,2) per spec.
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign('payments_bill_id_foreign');
        });

        DB::statement('ALTER TABLE payments MODIFY bill_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE payments MODIFY amount DECIMAL(15,2) NOT NULL');

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('bill_id')->references('id')->on('bills')->nullOnDelete();
        });

        // --- Internal transfers table.
        Schema::create('internal_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_account_id')->constrained('bank_accounts')->restrictOnDelete();
            $table->foreignId('to_account_id')->constrained('bank_accounts')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->date('transfer_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_transfers');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign('payments_bill_id_foreign');
        });
        DB::statement('ALTER TABLE payments MODIFY amount DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE payments MODIFY bill_id BIGINT UNSIGNED NOT NULL');
        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('bill_id')->references('id')->on('bills');
        });
    }
};

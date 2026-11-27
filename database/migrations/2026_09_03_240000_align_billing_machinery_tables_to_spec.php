<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------- machineries ----------
        Schema::table('machineries', function (Blueprint $table) {
            if (!Schema::hasColumn('machineries', 'status')) {
                $table->boolean('status')->default(true)->after('hourly_rate');
            }
        });

        // ---------- machinery_logs ----------
        Schema::table('machinery_logs', function (Blueprint $table) {
            if (Schema::hasColumn('machinery_logs', 'word_date')) {
                $table->renameColumn('word_date', 'work_date');
            }
            if (!Schema::hasColumn('machinery_logs', 'notes')) {
                $table->text('notes')->nullable()->after('total_amount');
            }
            $table->decimal('total_amount', 15, 2)->change();
        });

        // ---------- bills ----------
        Schema::table('bills', function (Blueprint $table) {
            if (Schema::hasColumn('bills', 'work_catgeory')) {
                $table->dropColumn('work_catgeory');
            }
            if (Schema::hasColumn('bills', 'attachments')) {
                $table->renameColumn('attachments', 'attachment');
            }
            if (!Schema::hasColumn('bills', 'work_category_id')) {
                $table->foreignId('work_category_id')->nullable()->after('site_id')->constrained('work_categories')->nullOnDelete();
            }
            if (!Schema::hasColumn('bills', 'status')) {
                $table->enum('status', ['unpaid', 'partially_paid', 'paid'])->default('unpaid')->after('balance_amount');
            }
            $table->decimal('total_amount', 15, 2)->change();
            $table->decimal('paid_amount', 15, 2)->change();
            $table->decimal('balance_amount', 15, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('machineries', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('machinery_logs', function (Blueprint $table) {
            $table->renameColumn('work_date', 'word_date');
            $table->dropColumn('notes');
            $table->decimal('total_amount', 10, 2)->change();
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->string('work_catgeory')->nullable();
            $table->renameColumn('attachment', 'attachments');
            $table->dropConstrainedForeignId('work_category_id');
            $table->dropColumn('status');
            $table->decimal('total_amount', 10, 2)->change();
            $table->decimal('paid_amount', 10, 2)->change();
            $table->decimal('balance_amount', 10, 2)->change();
        });
    }
};

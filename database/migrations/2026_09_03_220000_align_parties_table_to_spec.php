<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            // Remove old columns that no longer apply to the new spec
            if (Schema::hasColumn('parties', 'work_category_id')) {
                $table->dropForeign(['work_category_id']);
                $table->dropColumn('work_category_id');
            }
            if (Schema::hasColumn('parties', 'parties_type')) {
                $table->dropColumn('parties_type');
            }
            if (Schema::hasColumn('parties', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('parties', 'city')) {
                $table->dropColumn('city');
            }

            // Add new-spec columns
            if (!Schema::hasColumn('parties', 'type')) {
                $table->enum('type', ['contractor', 'vendor', 'employee'])->default('contractor')->after('name');
            }
            if (!Schema::hasColumn('parties', 'opening_balance')) {
                $table->decimal('opening_balance', 15, 2)->default(0)->after('address');
            }
            if (!Schema::hasColumn('parties', 'current_outstanding')) {
                $table->decimal('current_outstanding', 15, 2)->default(0)->after('opening_balance');
            }
            if (!Schema::hasColumn('parties', 'status')) {
                $table->boolean('status')->default(true)->after('current_outstanding');
            }
        });
    }

    public function down(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            $table->dropColumn(['type', 'opening_balance', 'current_outstanding', 'status']);
            $table->foreignId('work_category_id')->nullable()->after('id');
            $table->string('parties_type')->nullable()->after('name');
            $table->string('email')->nullable()->after('parties_type');
            $table->string('city')->nullable()->after('phone');
        });
    }
};

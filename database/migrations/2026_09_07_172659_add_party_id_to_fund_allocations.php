<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fund_allocations', function (Blueprint $table) {
            $table->foreignId('party_id')->nullable()->after('site_id')->constrained('parties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('fund_allocations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('party_id');
        });
    }
};
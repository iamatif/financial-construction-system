<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->renameColumn('locations', 'location');
            $table->text('location')->change()->nullable();
            $table->date('end_date')->nullable()->after('start_date');
            $table->text('notes')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn('end_date');
            $table->string('location', 255)->nullable()->change();
            $table->renameColumn('location', 'locations');
        });
    }
};

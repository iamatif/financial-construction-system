<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->dropUnique(['cnic']);
            $table->string('phone', 30)->nullable()->change();
            $table->string('cnic', 20)->nullable()->change();
            $table->text('address')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('parties', function (Blueprint $table) {
            $table->unique('phone');
            $table->unique('cnic');
            $table->string('phone', 30)->nullable(false)->change();
            $table->string('cnic', 20)->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
        });
    }
};

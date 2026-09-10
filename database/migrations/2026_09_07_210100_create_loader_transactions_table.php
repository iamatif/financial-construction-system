<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loader_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loader_id')->constrained('loaders')->cascadeOnDelete();
            $table->enum('type', ['payment', 'work'])->comment('payment = money given to loader, work = loader labour earned');
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date');
            $table->string('ref_no')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loader_transactions');
    }
};
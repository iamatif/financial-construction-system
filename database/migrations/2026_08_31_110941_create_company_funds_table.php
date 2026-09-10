<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\CompanyFundType;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('company_funds', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount',10,2)->nullable();
            $table->date('received_date'); 
            $table->foreignId('bank_accounts_id')->constrained()->onDelete('cascade');
            $table->string('payment_method')->default(CompanyFundType::Bank->value);
            $table->string('reference_no')->nullable();
            $table->string('attatcment')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_funds');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('counterparty_id')->nullable()->constrained()->nullOnDelete();
            $table->string('external_id');
            $table->timestampTz('occurred_at')->index();
            $table->text('description')->nullable();
            $table->text('comment')->nullable();
            $table->bigInteger('amount_minor');
            $table->bigInteger('operation_amount_minor')->nullable();
            $table->bigInteger('commission_minor')->nullable();
            $table->string('currency_code', 3);
            $table->bigInteger('balance_minor')->nullable();
            $table->string('counterparty_name')->nullable();
            $table->string('counterparty_edrpou')->nullable();
            $table->string('counterparty_iban')->nullable();
            $table->string('receipt_id')->nullable();
            $table->string('invoice_id')->nullable();
            $table->boolean('hold')->default(false);
            $table->json('raw_payload');
            $table->timestamps();
            $table->unique(['bank_account_id', 'external_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

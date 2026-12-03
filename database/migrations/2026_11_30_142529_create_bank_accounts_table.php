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
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monobank_connection_id')->constrained()->cascadeOnDelete();
            $table->string('external_id');
            $table->string('type');
            $table->string('currency_code', 3);
            $table->string('iban')->nullable();
            $table->bigInteger('balance_minor')->nullable();
            $table->boolean('is_fop')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['monobank_connection_id', 'external_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};

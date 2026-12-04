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
        Schema::create('monobank_clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monobank_connection_id')->constrained()->cascadeOnDelete();
            $table->string('external_client_id');
            $table->string('role');
            $table->string('name');
            $table->string('tin')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('raw_data')->nullable();
            $table->timestamps();

            $table->unique(['monobank_connection_id', 'external_client_id']);
            $table->index(['monobank_connection_id', 'role', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monobank_clients');
    }
};

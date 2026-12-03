<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['bank_accounts', 'transactions'] as $table) {
            DB::table($table)->where('currency_code', '980')->update(['currency_code' => 'UAH']);
            DB::table($table)->where('currency_code', '840')->update(['currency_code' => 'USD']);
            DB::table($table)->where('currency_code', '978')->update(['currency_code' => 'EUR']);
            DB::table($table)->where('currency_code', '826')->update(['currency_code' => 'GBP']);
            DB::table($table)->where('currency_code', '985')->update(['currency_code' => 'PLN']);
        }
    }

    public function down(): void
    {
        foreach (['bank_accounts', 'transactions'] as $table) {
            DB::table($table)->where('currency_code', 'UAH')->update(['currency_code' => '980']);
            DB::table($table)->where('currency_code', 'USD')->update(['currency_code' => '840']);
            DB::table($table)->where('currency_code', 'EUR')->update(['currency_code' => '978']);
            DB::table($table)->where('currency_code', 'GBP')->update(['currency_code' => '826']);
            DB::table($table)->where('currency_code', 'PLN')->update(['currency_code' => '985']);
        }
    }
};

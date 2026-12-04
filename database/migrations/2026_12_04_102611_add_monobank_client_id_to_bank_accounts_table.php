<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->foreignId('monobank_client_id')
                ->nullable()
                ->after('monobank_connection_id')
                ->constrained()
                ->cascadeOnDelete();
        });

        $now = now();

        DB::table('monobank_connections')
            ->orderBy('id')
            ->each(function (object $connection) use ($now): void {
                $decodedSnapshot = is_string($connection->client_snapshot)
                    ? json_decode($connection->client_snapshot, true)
                    : (array) ($connection->client_snapshot ?? []);
                $snapshot = is_array($decodedSnapshot) ? $decodedSnapshot : [];

                $ownerExternalId = (string) ($snapshot['clientId'] ?? "owner:{$connection->id}");
                $ownerId = DB::table('monobank_clients')->insertGetId([
                    'monobank_connection_id' => $connection->id,
                    'external_client_id' => $ownerExternalId,
                    'role' => 'owner',
                    'name' => (string) ($snapshot['name'] ?? $connection->owner_name ?? $connection->name),
                    'tin' => null,
                    'is_active' => true,
                    'raw_data' => json_encode([
                        'clientId' => $snapshot['clientId'] ?? null,
                        'name' => $snapshot['name'] ?? null,
                    ], JSON_THROW_ON_ERROR),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($snapshot['accounts'] ?? [] as $account) {
                    if (! is_array($account) || empty($account['id'])) {
                        continue;
                    }

                    DB::table('bank_accounts')
                        ->where('monobank_connection_id', $connection->id)
                        ->where('external_id', $account['id'])
                        ->update(['monobank_client_id' => $ownerId]);
                }

                foreach ($snapshot['managedClients'] ?? [] as $index => $managedClient) {
                    if (! is_array($managedClient)) {
                        continue;
                    }

                    $managedExternalId = (string) ($managedClient['clientId']
                        ?? $managedClient['tin']
                        ?? "managed:{$connection->id}:{$index}");
                    $managedClientId = DB::table('monobank_clients')->insertGetId([
                        'monobank_connection_id' => $connection->id,
                        'external_client_id' => $managedExternalId,
                        'role' => 'managed',
                        'name' => (string) ($managedClient['name'] ?? 'Керований клієнт'),
                        'tin' => isset($managedClient['tin']) ? (string) $managedClient['tin'] : null,
                        'is_active' => true,
                        'raw_data' => json_encode($managedClient, JSON_THROW_ON_ERROR),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    foreach ($managedClient['accounts'] ?? [] as $account) {
                        if (! is_array($account) || empty($account['id'])) {
                            continue;
                        }

                        DB::table('bank_accounts')
                            ->where('monobank_connection_id', $connection->id)
                            ->where('external_id', $account['id'])
                            ->update(['monobank_client_id' => $managedClientId]);
                    }
                }

                DB::table('bank_accounts')
                    ->where('monobank_connection_id', $connection->id)
                    ->whereNull('monobank_client_id')
                    ->update(['monobank_client_id' => $ownerId]);
            });

        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('monobank_client_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('monobank_client_id');
        });
    }
};

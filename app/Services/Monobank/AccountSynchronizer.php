<?php

namespace App\Services\Monobank;

use App\Models\MonobankClient;
use App\Models\MonobankConnection;
use App\Support\CurrencyCode;
use Illuminate\Support\Facades\DB;

class AccountSynchronizer
{
    public function synchronize(MonobankConnection $connection, array $clientInfo): int
    {
        return DB::transaction(function () use ($connection, $clientInfo): int {
            $connection->clients()->update(['is_active' => false]);
            $connection->bankAccounts()->update(['is_active' => false]);

            $owner = $this->synchronizeClient(
                $connection,
                [
                    'clientId' => $clientInfo['clientId'] ?? "owner:{$connection->id}",
                    'name' => $clientInfo['name'] ?? $connection->owner_name ?? $connection->name,
                ],
                MonobankClient::ROLE_OWNER,
            );
            $accountCount = $this->synchronizeAccounts($connection, $owner, $clientInfo['accounts'] ?? []);

            foreach ($clientInfo['managedClients'] ?? [] as $index => $managedClient) {
                if (! is_array($managedClient)) {
                    continue;
                }

                $managedClient['clientId'] ??= $managedClient['tin'] ?? "managed:{$connection->id}:{$index}";
                $client = $this->synchronizeClient($connection, $managedClient, MonobankClient::ROLE_MANAGED);
                $accountCount += $this->synchronizeAccounts($connection, $client, $managedClient['accounts'] ?? []);
            }

            return $accountCount;
        });
    }

    private function synchronizeClient(MonobankConnection $connection, array $data, string $role): MonobankClient
    {
        return $connection->clients()->updateOrCreate(
            ['external_client_id' => (string) $data['clientId']],
            [
                'role' => $role,
                'name' => (string) ($data['name'] ?? 'Невідомий клієнт'),
                'tin' => isset($data['tin']) ? (string) $data['tin'] : null,
                'is_active' => true,
                'raw_data' => $data,
            ],
        );
    }

    private function synchronizeAccounts(
        MonobankConnection $connection,
        MonobankClient $client,
        array $accounts,
    ): int {
        $synchronizedCount = 0;

        foreach ($accounts as $account) {
            if (! is_array($account) || empty($account['id'])) {
                continue;
            }

            $connection->bankAccounts()->updateOrCreate(
                ['external_id' => $account['id']],
                [
                    'monobank_client_id' => $client->id,
                    'type' => $account['type'] ?? 'unknown',
                    'currency_code' => CurrencyCode::normalize($account['currencyCode'] ?? null),
                    'iban' => $account['iban'] ?? null,
                    'balance_minor' => $account['balance'] ?? null,
                    'is_fop' => ($account['type'] ?? null) === 'fop',
                    'is_active' => true,
                ],
            );
            $synchronizedCount++;
        }

        return $synchronizedCount;
    }
}

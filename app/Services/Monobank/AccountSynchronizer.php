<?php

namespace App\Services\Monobank;

use App\Models\MonobankConnection;
use App\Support\CurrencyCode;

class AccountSynchronizer
{
    public function synchronize(MonobankConnection $connection, array $clientInfo): int
    {
        $accounts = collect($clientInfo['accounts'] ?? [])
            ->merge(collect($clientInfo['managedClients'] ?? [])->flatMap(fn (array $client): array => $client['accounts'] ?? []));

        foreach ($accounts as $account) {
            $connection->bankAccounts()->updateOrCreate(
                ['external_id' => $account['id']],
                [
                    'type' => $account['type'] ?? 'unknown',
                    'currency_code' => CurrencyCode::normalize($account['currencyCode'] ?? null),
                    'iban' => $account['iban'] ?? null,
                    'balance_minor' => $account['balance'] ?? null,
                    'is_fop' => ($account['type'] ?? null) === 'fop',
                    'is_active' => true,
                ],
            );
        }

        return $accounts->count();
    }
}

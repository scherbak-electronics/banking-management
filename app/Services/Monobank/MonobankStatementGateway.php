<?php

namespace App\Services\Monobank;

use App\Models\BankAccount;
use Illuminate\Support\Facades\Cache;

class MonobankStatementGateway
{
    private const MINIMUM_INTERVAL_SECONDS = 60;

    public function __construct(private MonobankApiClient $client) {}

    public function fetch(BankAccount $account, int $from, int $to): array
    {
        return Cache::lock('monobank:statement-api', 120)->block(120, function () use ($account, $from, $to): array {
            $lastRequestAt = (int) Cache::get('monobank:statement-api:last-request-at', 0);
            $waitSeconds = self::MINIMUM_INTERVAL_SECONDS - (time() - $lastRequestAt);

            if ($waitSeconds > 0) {
                sleep($waitSeconds);
            }

            try {
                return $this->client->statement(
                    $account->connection->token,
                    $account->external_id,
                    $from,
                    $to,
                );
            } finally {
                Cache::put('monobank:statement-api:last-request-at', time(), 3600);
            }
        });
    }
}

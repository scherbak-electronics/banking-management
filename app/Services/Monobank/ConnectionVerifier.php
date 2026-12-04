<?php

namespace App\Services\Monobank;

use App\Models\MonobankConnection;

class ConnectionVerifier
{
    public function __construct(
        private MonobankApiClient $client,
        private AccountSynchronizer $synchronizer,
    ) {}

    public function verify(MonobankConnection $connection): int
    {
        $clientInfo = $this->client->clientInfo($connection->token);
        $count = $this->synchronizer->synchronize($connection, $clientInfo);

        $connection->update([
            'owner_name' => $clientInfo['name'] ?? null,
            'status' => 'connected',
            'client_snapshot' => $clientInfo,
            'checked_at' => now(),
        ]);

        return $count;
    }
}

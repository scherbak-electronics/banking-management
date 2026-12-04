<?php

namespace Tests\Feature\Services\Monobank;

use App\Models\MonobankConnection;
use App\Services\Monobank\ConnectionVerifier;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ConnectionVerifierTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_connection_is_verified_and_accounts_are_received(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.monobank.ua/personal/client-info' => Http::response([
                'name' => 'Тестовий ФОП',
                'accounts' => [[
                    'id' => 'account-1',
                    'type' => 'fop',
                    'currencyCode' => 980,
                    'iban' => 'UA123456789',
                    'balance' => 125000,
                ]],
            ]),
        ]);
        $connection = MonobankConnection::create([
            'name' => 'Основний ФОП',
            'token' => 'test-token',
        ]);

        $count = app(ConnectionVerifier::class)->verify($connection);

        $this->assertSame(1, $count);
        $this->assertDatabaseHas('monobank_connections', [
            'id' => $connection->id,
            'owner_name' => 'Тестовий ФОП',
            'status' => 'connected',
        ]);
        $this->assertDatabaseHas('bank_accounts', [
            'monobank_connection_id' => $connection->id,
            'external_id' => 'account-1',
            'currency_code' => 'UAH',
            'is_fop' => true,
        ]);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.monobank.ua/personal/client-info'
            && $request->hasHeader('X-Token', 'test-token'));
    }
}

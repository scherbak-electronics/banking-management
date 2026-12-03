<?php

namespace App\Services\Monobank;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MonobankApiClient
{
    public function clientInfo(string $token): array
    {
        try {
            return Http::baseUrl('https://api.monobank.ua')
                ->withHeaders(['X-Token' => $token])
                ->acceptJson()
                ->connectTimeout(10)
                ->timeout(30)
                ->get('/personal/client-info')
                ->throw()
                ->json();
        } catch (ConnectionException) {
            throw new RuntimeException('Не вдалося підключитися до Monobank API.');
        } catch (RequestException $exception) {
            throw new RuntimeException(
                'Monobank API повернув HTTP '.$exception->response->status().'.'
            );
        }
    }

    public function statement(string $token, string $accountId, int $from, int $to): array
    {
        try {
            for ($attempt = 1; $attempt <= 3; $attempt++) {
                $response = Http::baseUrl('https://api.monobank.ua')
                    ->withHeaders(['X-Token' => $token])
                    ->acceptJson()
                    ->connectTimeout(10)
                    ->timeout(30)
                    ->get("/personal/statement/{$accountId}/{$from}/{$to}");

                if ($response->status() !== 429 || $attempt === 3) {
                    return $response->throw()->json();
                }

                sleep(max(60, (int) $response->header('Retry-After')));
            }

            return [];
        } catch (ConnectionException) {
            throw new RuntimeException('Не вдалося підключитися до Monobank API.');
        } catch (RequestException $exception) {
            throw new RuntimeException('Monobank API повернув HTTP '.$exception->response->status().'.');
        }
    }
}

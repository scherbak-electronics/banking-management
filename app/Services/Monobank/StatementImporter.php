<?php

namespace App\Services\Monobank;

use App\Models\BankAccount;
use App\Models\Counterparty;
use App\Support\CurrencyCode;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

class StatementImporter
{
    private const MAXIMUM_INTERVAL_DAYS = 31;

    private const PAGE_LIMIT = 500;

    public function __construct(private MonobankStatementGateway $gateway) {}

    public function import(BankAccount $account, CarbonImmutable $from, CarbonImmutable $to): int
    {
        $totalImported = 0;
        $intervalStart = $from->startOfDay();
        $finalEnd = $to->endOfDay();

        while ($intervalStart->lessThanOrEqualTo($finalEnd)) {
            $intervalEnd = $intervalStart->addDays(self::MAXIMUM_INTERVAL_DAYS)->subSecond()->min($finalEnd);
            $totalImported += $this->importInterval($account, $intervalStart, $intervalEnd);
            $intervalStart = $intervalEnd->addSecond();
        }

        return $totalImported;
    }

    private function importInterval(BankAccount $account, CarbonImmutable $from, CarbonImmutable $to): int
    {
        $cursorTo = $to->timestamp;
        $importedIds = [];

        do {
            $items = $this->gateway->fetch($account, $from->timestamp, $cursorTo);

            foreach ($items as $item) {
                $this->persistItem($account, $item);
                $importedIds[$item['id']] = true;
            }

            if (count($items) < self::PAGE_LIMIT) {
                break;
            }

            $oldestTimestamp = collect($items)->min('time');

            if (! is_int($oldestTimestamp) || $oldestTimestamp >= $cursorTo || $oldestTimestamp <= $from->timestamp) {
                break;
            }

            $cursorTo = $oldestTimestamp - 1;
        } while ($cursorTo > $from->timestamp);

        return count($importedIds);
    }

    private function persistItem(BankAccount $account, array $item): void
    {
        $counterparty = $this->resolveCounterparty($item);

        $account->transactions()->updateOrCreate(
            ['external_id' => $item['id']],
            [
                'counterparty_id' => $counterparty?->id,
                'occurred_at' => CarbonImmutable::createFromTimestamp($item['time'], 'Europe/Kyiv'),
                'description' => $item['description'] ?? null,
                'comment' => $item['comment'] ?? null,
                'amount_minor' => $item['amount'],
                'operation_amount_minor' => $item['operationAmount'] ?? null,
                'commission_minor' => $item['commissionRate'] ?? null,
                'currency_code' => CurrencyCode::normalize($item['currencyCode'] ?? $account->currency_code),
                'balance_minor' => $item['balance'] ?? null,
                'counterparty_name' => $item['counterName'] ?? null,
                'counterparty_edrpou' => $item['counterEdrpou'] ?? null,
                'counterparty_iban' => $item['counterIban'] ?? null,
                'receipt_id' => $item['receiptId'] ?? null,
                'invoice_id' => $item['invoiceId'] ?? null,
                'hold' => $item['hold'] ?? false,
                'raw_payload' => $item,
            ],
        );
    }

    private function resolveCounterparty(array $item): ?Counterparty
    {
        $name = trim($item['counterName'] ?? '');
        $edrpou = trim($item['counterEdrpou'] ?? '');
        $iban = trim($item['counterIban'] ?? '');

        if ($name === '' && $edrpou === '' && $iban === '') {
            return null;
        }

        $counterparty = $edrpou !== ''
            ? Counterparty::firstOrCreate(['edrpou' => $edrpou], ['name' => $name ?: 'Невідомий контрагент'])
            : Counterparty::firstOrCreate(['name' => Str::squish($name ?: 'Невідомий контрагент')], ['requires_review' => true]);

        if ($iban !== '') {
            $counterparty->update(['ibans' => collect($counterparty->ibans)->push($iban)->unique()->values()->all()]);
        }

        return $counterparty;
    }
}

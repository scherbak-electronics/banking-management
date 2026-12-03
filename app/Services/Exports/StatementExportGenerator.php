<?php

namespace App\Services\Exports;

use App\Models\Export;
use App\Models\Transaction;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use ZipArchive;

class StatementExportGenerator
{
    public function generate(Export $export): Export
    {
        $directory = storage_path("app/private/exports/{$export->id}_{$export->date_from->format('Y-m-d')}_{$export->date_to->format('Y-m-d')}");
        File::ensureDirectoryExists($directory.'/Excel');
        File::ensureDirectoryExists($directory.'/PDF');

        $transactions = Transaction::query()
            ->with(['bankAccount.connection', 'counterparty'])
            ->whereBetween('occurred_at', [$export->date_from->startOfDay(), $export->date_to->endOfDay()])
            ->where('hold', false)
            ->orderBy('occurred_at')
            ->get();

        $allTransactionsPath = $directory.'/All_transactions.xlsx';
        $summaryXlsxPath = $directory.'/Summary.xlsx';
        $summaryPdfPath = $directory.'/Summary.pdf';

        $this->writeTransactionsWorkbook($transactions, $allTransactionsPath, 'Всі операції');
        $this->writeSummaryWorkbook($transactions, $summaryXlsxPath);
        $this->writeSummaryPdf($transactions, $summaryPdfPath);

        foreach ($transactions->groupBy(fn (Transaction $transaction): string => (string) ($transaction->counterparty_id ?: 'unknown')) as $group) {
            $counterparty = $group->first()->counterparty;
            $name = $counterparty?->name ?? 'Невизначені операції';
            $code = $counterparty?->edrpou;
            $filename = Str::slug($name.' '.($code ?: 'unknown'), '_');

            $this->writeTransactionsWorkbook($group, "{$directory}/Excel/{$filename}.xlsx", 'Операції');
            $this->writePdf($group, "{$directory}/PDF/{$filename}.pdf", 'ВИПИСКА ЗА КОНТРАГЕНТОМ');
        }

        $zipPath = $directory.'/Export.zip';
        $this->createZip($directory, $zipPath);

        $export->update([
            'status' => 'completed',
            'xlsx_path' => $this->relativePath($summaryXlsxPath),
            'pdf_path' => $this->relativePath($summaryPdfPath),
            'zip_path' => $this->relativePath($zipPath),
            'completed_at' => now(),
        ]);

        return $export->refresh();
    }

    private function writeTransactionsWorkbook(Collection $transactions, string $path, string $sheetTitle): void
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet()->setTitle($sheetTitle);
        $headers = ['Дата', 'ID операції', 'Рахунок ФОП', 'Контрагент', 'ЄДРПОУ', 'IBAN контрагента', 'Призначення', 'Коментар', 'Надходження', 'Списання', 'Комісія', 'Валюта', 'Залишок рахунку'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:M1')->getFont()->setBold(true);
        $sheet->getStyle('A1:M1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFDCE6F1');

        foreach ($transactions->values() as $index => $transaction) {
            $row = $index + 2;
            $amount = $transaction->amount_minor / 100;
            $sheet->fromArray([
                $transaction->occurred_at->format('d.m.Y H:i'),
                $transaction->external_id,
                $transaction->bankAccount->iban,
                $transaction->counterparty_name,
                $transaction->counterparty_edrpou,
                $transaction->counterparty_iban,
                $transaction->description,
                $transaction->comment,
                $amount > 0 ? $amount : null,
                $amount < 0 ? abs($amount) : null,
                ($transaction->commission_minor ?? 0) / 100,
                $transaction->currency_code,
                $transaction->balance_minor === null ? null : $transaction->balance_minor / 100,
            ], null, "A{$row}");
            foreach (['B', 'C', 'E', 'F'] as $column) {
                $sheet->setCellValueExplicit("{$column}{$row}", (string) $sheet->getCell("{$column}{$row}")->getValue(), DataType::TYPE_STRING);
            }
        }

        $lastRow = max(2, $transactions->count() + 1);
        $sheet->freezePane('A2')->setAutoFilter("A1:M{$lastRow}");
        $sheet->getStyle("I2:M{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("A1:M{$lastRow}")->getAlignment()->setWrapText(true)->setVertical('top');
        foreach (range('A', 'M') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();
    }

    private function writeSummaryWorkbook(Collection $transactions, string $path): void
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet()->setTitle('Контрагенти');
        $sheet->fromArray(['Контрагент', 'ЄДРПОУ', 'Валюта', 'Кількість', 'Надходження', 'Списання', 'Чистий оборот'], null, 'A1');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $row = 2;

        foreach ($transactions->groupBy(fn (Transaction $item): string => ($item->counterparty_id ?: 'unknown').':'.$item->currency_code) as $group) {
            $income = $group->where('amount_minor', '>', 0)->sum('amount_minor') / 100;
            $expense = abs($group->where('amount_minor', '<', 0)->sum('amount_minor')) / 100;
            $sheet->fromArray([$group->first()->counterparty_name ?: 'Невизначено', $group->first()->counterparty_edrpou, $group->first()->currency_code, $group->count(), $income, $expense, $income - $expense], null, "A{$row}");
            $row++;
        }

        $sheet->freezePane('A2')->setAutoFilter('A1:G'.max(2, $row - 1));
        $sheet->getStyle('E2:G'.max(2, $row - 1))->getNumberFormat()->setFormatCode('#,##0.00');
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();
    }

    private function writePdf(Collection $transactions, string $path, string $title): void
    {
        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('exports.statement', compact('transactions', 'title'))->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->getCanvas()->page_text(760, 570, 'Сторінка {PAGE_NUM} з {PAGE_COUNT}', null, 8, [0.28, 0.33, 0.41]);
        File::put($path, $dompdf->output());
    }

    private function writeSummaryPdf(Collection $transactions, string $path): void
    {
        $summary = $transactions
            ->groupBy(fn (Transaction $item): string => ($item->counterparty_id ?: 'unknown').':'.$item->currency_code)
            ->map(function (Collection $group): array {
                $incomeMinor = $group->where('amount_minor', '>', 0)->sum('amount_minor');
                $expenseMinor = abs($group->where('amount_minor', '<', 0)->sum('amount_minor'));

                return [
                    'name' => $group->first()->counterparty_name ?: 'Невизначено',
                    'edrpou' => $group->first()->counterparty_edrpou,
                    'currency' => $group->first()->currency_code,
                    'count' => $group->count(),
                    'income' => $incomeMinor / 100,
                    'expense' => $expenseMinor / 100,
                    'net' => ($incomeMinor - $expenseMinor) / 100,
                ];
            })
            ->values();

        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('exports.summary', compact('summary'))->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->getCanvas()->page_text(500, 810, 'Сторінка {PAGE_NUM} з {PAGE_COUNT}', null, 8, [0.28, 0.33, 0.41]);
        File::put($path, $dompdf->output());
    }

    private function createZip(string $directory, string $zipPath): void
    {
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        foreach (File::allFiles($directory) as $file) {
            if ($file->getPathname() !== $zipPath) {
                $zip->addFile($file->getPathname(), $file->getRelativePathname());
            }
        }
        $zip->close();
    }

    private function relativePath(string $path): string
    {
        return Str::after($path, storage_path('app/'));
    }
}

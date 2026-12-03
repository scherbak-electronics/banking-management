<?php

namespace App\Console\Commands;

use App\Models\Export;
use App\Services\Exports\StatementExportGenerator;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('monobank:export {from : Start date YYYY-MM-DD} {to : End date YYYY-MM-DD}')]
#[Description('Generate XLSX, PDF and ZIP reports from imported Monobank transactions')]
class GenerateStatementExport extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(StatementExportGenerator $generator): int
    {
        $export = Export::create([
            'date_from' => $this->argument('from'),
            'date_to' => $this->argument('to'),
            'status' => 'running',
        ]);

        $generator->generate($export);
        $this->info("Export #{$export->id} generated successfully.");

        return self::SUCCESS;
    }
}

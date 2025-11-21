<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FamilyDatasImport;
use SplFileObject;

class ImportFamilyCommand extends Command
{
    protected $signature = 'import:family {file : Path to the CSV file}';
    protected $description = 'Import family data from a CSV file with progress bar';

    public function handle()
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return 1;
        }

        // Count total rows (fast line count)
        $this->info("Counting rows...");
        $file = new SplFileObject($filePath, 'r');
        $file->seek(PHP_INT_MAX);
        $totalRows = $file->key(); // line count
        $file = null;

        if ($totalRows <= 1) {
            $this->error("CSV file is empty or has only headers.");
            return 1;
        }

        $this->info("Total rows: " . number_format($totalRows - 1));

        // Create Progress Bar
        $progress = $this->output->createProgressBar($totalRows - 1);
        $progress->start();

        // Run import with callback
        Excel::import(new FamilyDatasImport($progress), $filePath);

        $progress->finish();
        $this->newLine(2);
        $this->info("Import complete!");

        return 0;
    }
}

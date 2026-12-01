<?php

namespace App\Console\Commands;

use App\Models\Resume;
use Illuminate\Console\Command;

class ImportJobSeekerViewsCsv extends Command
{
    protected $signature = 'resumes:import-views {path? : Path to PVC views CSV}';
    protected $description = 'Import views_count for resumes from Post Views Counter CSV without modifying other fields';

    public function handle(): int
    {
        $path = $this->argument('path') ?: storage_path('app/import/job_seeker_views.csv');
        if (!file_exists($path)) {
            $this->error("CSV file not found: {$path}");
            return 1;
        }

        $handle = fopen($path, 'r');
        if (!$handle) {
            $this->error("Cannot open CSV file: {$path}");
            return 1;
        }

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return 1;
        }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $updated = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($headers)) continue;
            $data = array_combine($headers, $row);
            $title = trim($data['Post Title'] ?? '');
            $views = (int) ($data['Views'] ?? 0);
            if ($title === '' || $views <= 0) continue;

            $count = Resume::where('job_title', $title)->update(['views_count' => $views]);
            $updated += $count;
        }

        fclose($handle);
        $this->info("Updated views_count for {$updated} resumes.");
        return 0;
    }
}

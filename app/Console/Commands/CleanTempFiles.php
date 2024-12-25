<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CleanTempFiles extends Command
{
    protected $signature = 'clean:temp';
    protected $description = 'Remove old temporary files from storage';

    public function handle(): void
    {
        $this->cleanTemps('app/private/livewire-tmp');
        $this->cleanTemps('app/public/tmp');

        $this->info('Temporary files cleaned successfully.');
    }

    private function cleanTemps(string $storageDir): void
    {
        $temps = storage_path($storageDir);

        $files = File::allFiles($temps);

        $dirs = File::directories($temps);

        foreach ($files as $file) {
            // Check if the file is older than 24 hours (86400 seconds)
            if (filemtime($file) < now()->subDay()->timestamp) {
                File::delete($file);
                $this->info("Deleted: " . $file);
            }
        }

        if (count($dirs) > 0) {
            foreach ($dirs as $dir) {
                if (count(File::files($dir)) === 0) File::deleteDirectory($dir);
            }
        }

    }
}

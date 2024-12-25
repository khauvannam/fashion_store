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
        $livewire_temps = storage_path('app/private/livewire-tmp');
        $livewire_files = File::allFiles($livewire_temps);

        foreach ($livewire_files as $file) {
            // Check if the file is older than 24 hours (86400 seconds)
            if (filemtime($file) < now()->subDay()->timestamp) {
                File::delete($file);
                $this->info("Deleted: " . $file);
            }
        }

        $this->info('Temporary files cleaned successfully.');
    }
}

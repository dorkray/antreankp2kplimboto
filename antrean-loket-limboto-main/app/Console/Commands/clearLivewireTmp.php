<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class clearLivewireTmp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clearLivewireTmp';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean livewire temporary file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $oldFiles = Storage::files('livewire-tmp');

        foreach ($oldFiles as $oldFile) {
            Storage::delete($oldFile);
        }

        return Command::SUCCESS;
    }
}

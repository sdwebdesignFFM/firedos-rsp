<?php

namespace App\Console\Commands;

use App\Models\File;
use Illuminate\Console\Command;

class CreateThumbnailForDataStorageItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-thumbnail-for-data-storage-items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $files = File::all();

        foreach ($files as $file) {
            if (! $file->thumbnail) {
                dispatch(function () use ($file) {
                    $file->createThumbnail();
                });
            }
        }
    }
}

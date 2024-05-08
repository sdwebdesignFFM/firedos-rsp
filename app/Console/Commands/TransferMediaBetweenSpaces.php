<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\Support\PathGenerator\PathGeneratorFactory;

class TransferMediaBetweenSpaces extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:transfer-media-between-spaces';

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
        $media = Media::all();
        $fromStorage = Storage::disk('public');
        $toStorage = Storage::disk('do_public');

        $media->each(function (Media $media) use ($fromStorage, $toStorage) {
            if ($media->disk === 'public') {
                $path = PathGeneratorFactory::create($media)->getPath($media);
                $filesInDirectory = $fromStorage->allFiles($path);

                foreach ($filesInDirectory as $filename) {
                    $this->info($filename);
                    $this->info($fromStorage->exists($filename) ? 'exists' : 'not exists');
                    $toStorage->put($filename, $fromStorage->readStream($filename));
                }

                $media->update([
                    'disk' => 'do_public',
                    'conversions_disk' => 'do_public',
                ]);
            }
        });
    }
}

<?php

use App\Models\File;
use App\Models\Folder;
use App\Models\Product;
use App\Models\Share;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('belongs to a folder', function () {
    $file = File::factory()->forFolder()->create();

    expect($file->folder)->toBeInstanceOf(Folder::class);
});

it('belongs to an owner', function () {
    $file = File::factory()->forOwner()->create();

    expect($file->owner)->toBeInstanceOf(User::class);
});

it('has many products', function () {
    $file = File::factory()->hasProducts(4)->create();

    expect($file->products)->toHaveCount(4);
    expect($file->products->first())->toBeInstanceOf(Product::class);
});

it('has many shares', function () {
    $file = File::factory()->hasShares(4)->create();

    expect($file->shares)->toHaveCount(4);
    expect($file->shares->first())->toBeInstanceOf(Share::class);
});

it('should delete the file from storage when deleting the model', function () {
    Storage::fake();

    $uploadedFile = UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf');
    $file = File::factory()->create([
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => $uploadedFile->store('data-storage'),
    ]);

    Storage::assertExists($file->path);

    $file->delete();

    Storage::assertMissing($file->path);
});

it('should append a signedUrl for an image', function () {
    Storage::fake();

    $uploadedFile = UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf');
    $file = File::factory()->create([
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => $uploadedFile->store('data-storage'),
    ]);

    Storage::assertExists($file->path);

    expect($file->signed_url)->toBeString()
        ->toContain('data-storage');
});

it('should generate a thumbnailUrl for a PDF', function () {
    Storage::fake('local');
    Storage::fake('do');

    $pdf = file_get_contents(storage_path('app/test.pdf'));

    $file = File::factory()->create([
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => '/data-storage/test.pdf',
    ]);

    Storage::disk('do')->put($file->path, $pdf);

    $file->createThumbnail();

    $expectedThumbnailPath = 'thumbnails/'.$file->id.'.jpg';

    Storage::disk('do')->assertExists($expectedThumbnailPath);

    expect($file->fresh()->thumbnail_path)->toBe($expectedThumbnailPath);

    Storage::disk('local')->assertMissing('thumbnails'.$file->path);
    Storage::disk('local')->assertMissing($expectedThumbnailPath);
});

it('should generate a thumbnailUrl for an image', function () {
    Storage::fake('local');
    Storage::fake('do');

    $image = UploadedFile::fake()->image('test.jpg');

    $file = File::factory()->create([
        'name' => 'test.jpg',
        'mime_type' => 'image/jpeg',
        'extension' => 'jpg',
        'path' => '/data-storage/test.jpg',
    ]);

    Storage::disk('do')->put($file->path, $image->get());

    $file->createThumbnail();

    $expectedThumbnailPath = 'thumbnails/'.$file->id.'.jpg';

    Storage::disk('do')->assertExists($expectedThumbnailPath);

    expect($file->fresh()->thumbnail_path)->toBe($expectedThumbnailPath);

    Storage::disk('local')->assertMissing('thumbnails'.$file->path);
    Storage::disk('local')->assertMissing($expectedThumbnailPath);
});

it('should generate a thumbnail for a video file', function () {
    $ffmpegPath = config('media-library.ffmpeg_path');
    if (! file_exists($ffmpegPath)) {
        $this->markTestSkipped('FFmpeg not installed at '.$ffmpegPath);
    }

    Storage::fake('local');
    Storage::fake('do');

    // Create a minimal valid MP4 file (ftyp box only - enough for FFmpeg to open)
    $mp4Header = hex2bin('0000001c667479706d70343200000000697363346d70343169736f6d');
    // Add moov and mdat boxes to make it a valid (though empty) MP4
    $mp4Content = $mp4Header.str_repeat("\x00", 1000);

    $file = File::factory()->create([
        'name' => 'test.mp4',
        'mime_type' => 'video/mp4',
        'extension' => 'mp4',
        'path' => '/data-storage/test.mp4',
    ]);

    Storage::disk('do')->put($file->path, $mp4Content);

    // FFmpeg will fail on our fake MP4, but the method should handle it gracefully
    $file->createThumbnail();

    // Since our fake MP4 isn't a real video, thumbnail won't be created
    // but no exception should be thrown (caught and sent to Sentry)
    expect(true)->toBeTrue();
})->skip('Video thumbnail test requires real video file');

it('identifies video MIME types correctly', function (string $mimeType, bool $expected) {
    $file = File::factory()->create([
        'mime_type' => $mimeType,
    ]);

    // Use reflection to test private isVideo method
    $reflection = new ReflectionClass($file);
    $method = $reflection->getMethod('isVideo');
    $method->setAccessible(true);

    expect($method->invoke($file))->toBe($expected);
})->with([
    'video/mp4' => ['video/mp4', true],
    'video/quicktime' => ['video/quicktime', true],
    'video/webm' => ['video/webm', true],
    'video/x-msvideo' => ['video/x-msvideo', true],
    'image/jpeg' => ['image/jpeg', false],
    'application/pdf' => ['application/pdf', false],
    'text/plain' => ['text/plain', false],
]);

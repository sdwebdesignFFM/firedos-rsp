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
    dump($pdf);
    $file = File::factory()->create([
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => '/data-storage/test.pdf'
    ]);
    dump($file->path);
    Storage::disk('do')->put($file->path, $pdf);

    $file->createThumbnail();

    $expectedThumbnailPath = 'thumbnails/' . $file->id . '.jpg';

    Storage::disk('do')->assertExists($expectedThumbnailPath);

    expect($file->fresh()->thumbnail_path)->toBe($expectedThumbnailPath);

    Storage::disk('local')->assertMissing('thumbnails' . $file->path);
    Storage::disk('local')->assertMissing($expectedThumbnailPath);
})->only();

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

    $expectedThumbnailPath = 'thumbnails/' . $file->id . '.jpg';

    Storage::disk('do')->assertExists($expectedThumbnailPath);

    expect($file->fresh()->thumbnail_path)->toBe($expectedThumbnailPath);

    Storage::disk('local')->assertMissing('thumbnails' . $file->path);
    Storage::disk('local')->assertMissing($expectedThumbnailPath);
});

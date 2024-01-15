<?php

use App\Actions\ConvertTemporaryMedia;
use App\Models\ForumPost;
use App\Models\TemporaryMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should convert temporary media', function () {
    Storage::fake('public');
    $post = ForumPost::factory()->create();

    $temp = TemporaryMedia::factory()->create([
        'draft_id' => '123',
    ]);
    $temp->addMedia(UploadedFile::fake()->image('image.jpg'))
        ->toMediaCollection('default');

    ConvertTemporaryMedia::run($post, 'attachments', $temp->draft_id);

    expect($post->getMedia('attachments')->count())->toBe(1);
});

<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('can upload an avatar', function () {
    $admin = createAdmin();
    $partner = createPartner();

    Storage::fake();
    $this->actingAs($partner)
        ->post(route('user.avatar.store', $admin), [
            'avatar' => $file = UploadedFile::fake()->image('avatar.jpg'),
        ])
        ->assertForbidden();

    $this->actingAs($partner)
        ->post(route('user.avatar.store', $partner), [
            'avatar' => $file = UploadedFile::fake()->image('avatar.jpg'),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('media', [
        'model_type' => 'user',
        'model_id' => $partner->id,
        'collection_name' => 'avatar',
    ]);
});

it('can update an avatar', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $partner->addMedia(UploadedFile::fake()
        ->image('avatar.jpg'))
        ->toMediaCollection('avatar');

    Storage::fake();
    $this->actingAs($partner)
        ->post(route('user.avatar.store', $admin), [
            'avatar' => $file = UploadedFile::fake()->image('avatar2.jpg'),
        ])
        ->assertForbidden();

    $this->actingAs($partner)
        ->post(route('user.avatar.store', $partner), [
            'avatar' => $file = UploadedFile::fake()->image('avatar2.jpg'),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('media', [
        'model_type' => 'user',
        'model_id' => $partner->id,
        'collection_name' => 'avatar',
        'name' => 'avatar2',
    ]);
    $this->assertDatabaseMissing('media', [
        'model_type' => 'user',
        'model_id' => $partner->id,
        'collection_name' => 'avatar',
        'name' => 'avatar',
    ]);

    expect($partner->fresh()->getFirstMedia('avatar')->file_name)->toBe($file->name);
});

it('can delete an avatar', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $partner->addMedia(UploadedFile::fake()
        ->image('avatar.jpg'))
        ->toMediaCollection('avatar');

    Storage::fake();
    $this->actingAs($partner)
        ->delete(route('user.avatar.destroy', $admin))
        ->assertForbidden();

    $this->actingAs($partner)
        ->delete(route('user.avatar.destroy', $partner))
        ->assertRedirect();

    $this->assertDatabaseCount('media', 0);
});

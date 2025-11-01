<?php

use App\Models\File;
use App\Models\Folder;
use App\Notifications\FileSharedInternalNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->owner = createPartner();
    $this->sharedBy = createPartner();
    $this->recipient = createPartner();
});

it('links to parent folder when recipient has access (AB#605)', function () {
    // Create file in subfolder that recipient has access to
    $rootFolder = $this->owner->getRootFolder();

    $subfolder = Folder::factory()->create([
        'owner_id' => $this->owner->id,
        'parent_id' => $rootFolder->id,
        'name' => 'Subfolder',
    ]);

    // Share the folder with recipient (giving them access)
    $subfolder->shares()->create([
        'owner_id' => $this->owner->id,
        'shared_with_id' => $this->recipient->id,
        'permission' => 'read',
    ]);

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
        'folder_id' => $subfolder->id,
        'name' => 'test.pdf',
    ]);

    $notification = new FileSharedInternalNotification(
        shareable: $file,
        sharedBy: $this->sharedBy,
        message: 'Check this out'
    );

    $mailMessage = $notification->toMail($this->recipient);
    $viewData = $mailMessage->viewData;

    // Should link to the parent folder since recipient has access
    $expectedUrl = route('folders.show', $subfolder);
    expect($viewData['fileOrFolderUrl'])->toBe($expectedUrl);
    expect($viewData['fileOrFolder'])->toBe('File');
});

it('links to shared folder when recipient lacks parent folder access (AB#605)', function () {
    // Create file in subfolder that recipient does NOT have access to
    $rootFolder = $this->owner->getRootFolder();

    $subfolder = Folder::factory()->create([
        'owner_id' => $this->owner->id,
        'parent_id' => $rootFolder->id,
        'name' => 'Inaccessible Subfolder',
    ]);

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
        'folder_id' => $subfolder->id,
        'name' => 'test.pdf',
    ]);

    $notification = new FileSharedInternalNotification(
        shareable: $file,
        sharedBy: $this->sharedBy,
        message: 'Check this out'
    );

    $mailMessage = $notification->toMail($this->recipient);
    $viewData = $mailMessage->viewData;

    // Should link to the recipient's "Shared" folder since they lack parent access
    $recipientSharedFolder = $this->recipient->getSharedFolder();
    $expectedUrl = route('folders.show', $recipientSharedFolder);
    expect($viewData['fileOrFolderUrl'])->toBe($expectedUrl);
    expect($viewData['fileOrFolder'])->toBe('File');
});

it('links to shared folder when file is from owner root (AB#605)', function () {
    // Get existing root folder
    $rootFolder = $this->owner->getRootFolder();

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
        'folder_id' => $rootFolder->id,
        'name' => 'test.pdf',
    ]);

    $notification = new FileSharedInternalNotification(
        shareable: $file,
        sharedBy: $this->sharedBy,
        message: 'Check this out'
    );

    $mailMessage = $notification->toMail($this->recipient);
    $viewData = $mailMessage->viewData;

    // Files shared from owner's root should link to recipient's "Shared" folder
    $recipientSharedFolder = $this->recipient->getSharedFolder();
    $expectedUrl = route('folders.show', $recipientSharedFolder);
    expect($viewData['fileOrFolderUrl'])->toBe($expectedUrl);
    expect($viewData['fileOrFolder'])->toBe('File');
});

it('links to itself when shareable is a folder', function () {
    $rootFolder = $this->owner->getRootFolder();

    $folder = Folder::factory()->create([
        'owner_id' => $this->owner->id,
        'parent_id' => $rootFolder->id,
        'name' => 'Shared Folder',
    ]);

    $notification = new FileSharedInternalNotification(
        shareable: $folder,
        sharedBy: $this->sharedBy,
        message: 'Check this folder'
    );

    $mailMessage = $notification->toMail($this->recipient);
    $viewData = $mailMessage->viewData;

    // Folders should link to themselves
    $expectedUrl = route('folders.show', $folder);
    expect($viewData['fileOrFolderUrl'])->toBe($expectedUrl);
    expect($viewData['fileOrFolder'])->toBe('Folder');
});

it('includes folder-specific message when sharing folder', function () {
    $rootFolder = $this->owner->getRootFolder();

    $folder = Folder::factory()->create([
        'owner_id' => $this->owner->id,
        'parent_id' => $rootFolder->id,
        'name' => 'Shared Folder',
    ]);

    $notification = new FileSharedInternalNotification(
        shareable: $folder,
        sharedBy: $this->sharedBy,
        message: null
    );

    $mailMessage = $notification->toMail($this->recipient);

    // Check that folder-specific line is added
    expect($mailMessage->introLines)->toContain('This folder and all its contents have been shared with you.');
});

it('does not include folder message when sharing file', function () {
    $rootFolder = $this->owner->getRootFolder();

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
        'folder_id' => $rootFolder->id,
        'name' => 'test.pdf',
    ]);

    $notification = new FileSharedInternalNotification(
        shareable: $file,
        sharedBy: $this->sharedBy,
        message: null
    );

    $mailMessage = $notification->toMail($this->recipient);

    // File should not have the folder-specific message
    expect($mailMessage->introLines)->not->toContain('This folder and all its contents have been shared with you.');
});

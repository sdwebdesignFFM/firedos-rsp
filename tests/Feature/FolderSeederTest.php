<?php

use App\Models\Folder;
use Database\Seeders\FolderSeeder;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\seed;

it('should create a folder for synced one drive', function () {
    $admin = createAdmin();
    $staff = createStaff();
    $partner = createPartner();

    seed(FolderSeeder::class);

    $syncedOneDriveFolder = Folder::getSyncedOneDriveFolder();
    expect($syncedOneDriveFolder->exists())->toBeTrue();
    assertDatabaseHas('users', [
        'name' => 'System',
        'email' => 'system@firedos.de',
    ]);

    // Only admins and staff should have access to the synced one drive folder at start
    expect($syncedOneDriveFolder->shares()->count())->toBe(2);
});

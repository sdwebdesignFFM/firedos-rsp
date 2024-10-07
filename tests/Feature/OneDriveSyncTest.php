<?php

use App\Models\Folder;
use App\Models\OneDriveSync;

it('has belongs to folder', function () {
    $oneDriveSync = OneDriveSync::factory()->create();

    expect($oneDriveSync->folder)->toBeInstanceOf(Folder::class);
});

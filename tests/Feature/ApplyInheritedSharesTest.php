<?php

use App\Actions\ApplyInheritedShares;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;

beforeEach(function () {
    $this->owner = createPartner();
    $this->sharedUser = createPartner();
    $this->group = Group::factory()->create();
});

it('applies inherited shares to a new file', function () {
    $parentFolder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);
    $parentFolder->share([$this->sharedUser->toArray()], [], SharePermissionType::READ->value);
    expect($this->sharedUser->directlyAssignedShares->count())->toBe(1);

    $file = File::factory()->create([
        'folder_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);

    expect($this->sharedUser->fresh()->directlyAssignedShares->count())->toBe(2);
    expect($file->shares)->toHaveCount(1);
    expect($file->shares->first()->shared_with_id)->toBe($this->sharedUser->id);
    expect($file->shares->first()->permission)->toBe(SharePermissionType::READ);
});

it('applies inherited shares to a new subfolder', function () {
    $parentFolder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);
    $parentFolder->share([], [$this->group->toArray()], SharePermissionType::WRITE->value);
    expect($this->group->shares->count())->toBe(1);

    $subfolder = Folder::create([
        'name' => 'Subfolder',
        'parent_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);

    expect($this->group->fresh()->shares->count())->toBe(2);
    expect($subfolder->shares)->toHaveCount(1);
    expect($subfolder->shares->first()->group_id)->toBe($this->group->id);
    expect($subfolder->shares->first()->permission)->toBe(SharePermissionType::WRITE);
});

it('applies multiple inherited shares', function () {
    $parentFolder = Folder::factory()->create([
        'owner_id' => $this->owner->id,
        'parent_id' => $this->owner->getRootFolder()->id,
    ]);
    $parentFolder->share([$this->sharedUser->toArray()], [$this->group->toArray()], SharePermissionType::READ->value);
    expect($this->sharedUser->directlyAssignedShares->count())->toBe(1);
    expect($this->group->shares->count())->toBe(1);

    $file = File::factory()->create([
        'folder_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);

    expect($this->sharedUser->fresh()->directlyAssignedShares->count())->toBe(2);
    expect($this->group->fresh()->shares->count())->toBe(2);
    expect($file->shares)->toHaveCount(2);
    expect($file->shares->pluck('shared_with_id'))->toContain($this->sharedUser->id);
    expect($file->shares->pluck('group_id'))->toContain($this->group->id);
});

it('does not duplicate existing shares', function () {
    $parentFolder = Folder::factory()->create([
        'owner_id' => $this->owner->id,
        'parent_id' => $this->owner->getRootFolder()->id,
    ]);
    $parentFolder->share([$this->sharedUser->toArray()], [], SharePermissionType::READ->value);
    expect($this->sharedUser->directlyAssignedShares->count())->toBe(1);

    $file = File::factory()->create([
        'folder_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);
    expect($this->sharedUser->fresh()->directlyAssignedShares->count())->toBe(2);
    $file->share([$this->sharedUser->toArray()], [], SharePermissionType::READ->value);

    expect($this->sharedUser->fresh()->directlyAssignedShares->count())->toBe(2);
    expect($file->shares)->toHaveCount(1);
    expect($file->shares->first()->shared_with_id)->toBe($this->sharedUser->id);
    expect($file->shares->first()->permission)->toBe(SharePermissionType::READ);
});

it('does not apply shares if there is no parent', function () {
    $rootFolder = $this->owner->getRootFolder();

    ApplyInheritedShares::run($rootFolder);

    expect($rootFolder->shares)->toBeEmpty();
});

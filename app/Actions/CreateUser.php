<?php

namespace App\Actions;

use App\Mail\NewUserWelcomeMail;
use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateUser
{
    use AsAction;

    public function handle(array $data): User
    {
        $temporaryPassword = Str::password(14);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'organization_id' => $data['organization_id'] ?? null,
            'password' => bcrypt($temporaryPassword),
        ]);

        $user->groups()->sync($data['groupIds'] ?? []);
        $user->assignRole($data['role']);

        if ($user->hasRole(['admin', 'staff'])) {
            $this->assignOrganizationToAdminsAndStaff($user);
            $this->assignOneDriveFolderToAdminsAndStaff($user);
        }

        Mail::to($user)->send(new NewUserWelcomeMail($user, $temporaryPassword));

        return $user;
    }

    public function assignOrganizationToAdminsAndStaff(User $user): void
    {
        $organization = Organization::query()->firstWhere('name', 'FireDos');

        throw_if(is_null($organization), \Exception::class, 'Organization "FireDos" not found.');

        $user->update([
            'organization_id' => $organization->id,
        ]);
    }

    private function assignOneDriveFolderToAdminsAndStaff(User $user): void
    {
        $oneDriveFolder = Folder::getSyncedOneDriveFolder();

        $oneDriveFolder->share(
            users: [$user],
            groups: [],
            permission: SharePermissionType::READ->value,
        );
    }
}

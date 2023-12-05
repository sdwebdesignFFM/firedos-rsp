<?php

namespace App\Actions;

use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateOrCreateUserSettings
{
    use AsAction;

    public function handle(User $user, array $data): void
    {
        foreach ($data as $setting) {
            $user->userSettings()->updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}

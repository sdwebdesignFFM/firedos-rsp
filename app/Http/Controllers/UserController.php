<?php

namespace App\Http\Controllers;

use App\Actions\CreateUser;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $validated = $this->validate($request, [
            'q' => 'nullable|string',
            'limit' => 'nullable|integer',
        ]);

        $results = QueryBuilder::for(User::class)
            ->with(['organization', 'groups'])
            ->when($request->withUsedStorageVolume, function ($query) {
                $query->with(['ownedFiles'])
                    ->withUsedStorageVolume();
            })
            ->when($request->q, function ($query, $value) {
                $query->search($value);
            })
            ->defaultSort('name')
            ->paginate($validated['limit'] ?? 10);

        return UserResource::collection($results);
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', User::class);

        CreateUser::run($request->validated());

        return back();
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $user->update($request->only([
            'name',
            'email',
            'organization_id',
        ]));

        if ($request->filled('role')) {
            $user->syncRoles($request->safe()->role);
        }

        if ($request->filled('groupIds')) {
            $user->groups()->sync($request->safe()->groupIds);
        }

        return back();
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class UserController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $this->validate($request, [
            'q' => 'nullable|string',
            'limit' => 'nullable|integer',
        ]);

        $results = QueryBuilder::for(User::class)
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
}

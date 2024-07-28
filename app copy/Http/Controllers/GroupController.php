<?php

namespace App\Http\Controllers;

use App\Http\Requests\GroupRequest;
use App\Http\Resources\GroupResource;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $validated = $this->validate($request, [
            'q' => 'nullable|string',
            'limit' => 'nullable|integer',
        ]);

        return GroupResource::collection(
            QueryBuilder::for(Group::class)
                ->withCount('users')
                ->with('users:id,name,email')
                ->when($request->q, function ($query, $value) {
                    $query->search($value);
                })
                ->paginate($validated['limit'] ?? 10)
        );
    }

    public function store(GroupRequest $request)
    {
        $this->authorize('create', Group::class);

        DB::transaction(function () use ($request) {
            $group = Group::create($request->only(['name']));

            $group->users()->sync($request->userIds);
        });

        return back();
    }

    public function update(GroupRequest $request, Group $group)
    {
        $this->authorize('update', $group);

        DB::transaction(function () use ($request, $group) {
            $group->update($request->only([
                'name',
            ]));

            $group->users()->sync($request->userIds);
        });

        return back();
    }

    public function destroy(Group $group)
    {
        $this->authorize('delete', $group);

        $group->users()->detach();
        $group->delete();

        return back();
    }
}

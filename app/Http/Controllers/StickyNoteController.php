<?php

namespace App\Http\Controllers;

use App\Actions\CreateStickyNote;
use App\Actions\UpdateStickyNote;
use App\Http\Requests\StickyNoteRequest;
use App\Http\Resources\StickyNoteResource;
use App\Models\Board;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StickyNoteController extends Controller
{
    public function index(Board $board, Request $request)
    {
        $results = QueryBuilder::for(StickyNote::class)
            ->with('likes')
            ->withTranslationsForUser()
            ->allowedFilters([
                'type', 'title', 'body',
                AllowedFilter::scope('news'),
                AllowedFilter::scope('pinnedFirst'),
                AllowedFilter::scope('likedByMe'),
            ])
            ->allowedSorts([
                'created_at', 'updated_at',
            ])
            ->where('board_id', $board->id)
            ->visibleTo($request->user())
            ->when($request->q, function ($query, $value) {
                $query->search($value);
            })
            ->paginate($request->limit ?? 12)
            ->withQueryString();

        return StickyNoteResource::collection($results);
    }

    public function store(StickyNoteRequest $request, Board $board)
    {
        $this->authorize(
            'create',
            [StickyNote::class, StickyNoteType::from($request->type)]
        );

        CreateStickyNote::run(
            request: $request,
            user: $request->user(),
            board: $board
        );

        return back();
    }

    public function show(StickyNote $stickyNote)
    {
        $this->authorize('view', $stickyNote);

        return inertia('Boards/StickyNotes/Show', [
            'stickyNote' => StickyNoteResource::make($stickyNote->load([
                'translations' => fn ($query) => $query->withUsersLocale(),
                'user',
                'likes',
                'comments' => fn ($query) => $query->where('parent_id', null)->oldest(),
            ])
                ->loadCount('comments')),
        ]);
    }

    public function update(StickyNoteRequest $request, StickyNote $stickyNote)
    {
        $this->authorize('update', $stickyNote);

        UpdateStickyNote::run(
            request: $request,
            stickyNote: $stickyNote
        );

        return back();
    }

    public function destroy(StickyNote $stickyNote)
    {
        $this->authorize('delete', $stickyNote);
        $stickyNote->delete();

        return to_route('boards.show', $stickyNote->board_id);
    }
}

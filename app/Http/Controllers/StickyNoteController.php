<?php

namespace App\Http\Controllers;

use App\Actions\CreateStickyNote;
use App\Http\Requests\StoreStickNoteRequest;
use App\Http\Resources\StickyNoteResource;
use App\Models\Board;
use App\Models\StickyNote;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class StickyNoteController extends Controller
{
    public function index(Request $request)
    {
        $results = QueryBuilder::for(StickyNote::class)
            ->allowedFilters(['type', 'title', 'body'])
            ->paginate($request->limit ?? 10)
            ->through(fn (StickyNote $stickyNote) => [
                'id' => $stickyNote->id,
                'type' => $stickyNote->type,
                'title' => $stickyNote->title,
                'body' => $stickyNote->body,
                'image' => $stickyNote->image,
                'created_at' => $stickyNote->created_at,
                'updated_at' => $stickyNote->updated_at,
            ]);

        return StickyNoteResource::collection($results);
    }

    public function store(StoreStickNoteRequest $request, Board $board)
    {
        $stickyNote = CreateStickyNote::run(
            $request,
            $request->user(),
            $board
        );

        return redirect()->back();
    }
}

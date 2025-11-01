<?php

namespace App\Http\Controllers;

use App\Actions\ConvertTemporaryMedia;
use App\Http\Requests\StoreForumThreadRequest;
use App\Http\Requests\UpdateForumThreadRequest;
use App\Http\Resources\ForumThreadResource;
use App\Models\Enums\RoleType;
use App\Models\ForumCategory;
use App\Models\ForumThread;
use App\Models\User;
use App\Notifications\ForumThreadApprovalRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ForumThreadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $queryParams = $request->query();
        $threads = QueryBuilder::for(ForumThread::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::scope('self-created'),
                AllowedFilter::scope('popular-all-time'),
                AllowedFilter::scope('most-liked'),
                AllowedFilter::scope('no-replies'),
                AllowedFilter::scope('participating'),
                AllowedFilter::scope('unpublished'),
                AllowedFilter::scope('solved'),
                AllowedFilter::scope('unsolved'),
            ])->with(['category', 'user', 'latestPost.user'])
            ->published()
            ->withCount('posts')
            ->orderBy('pinned_at', 'desc')
            ->orderByLatestPost()
            ->paginate(20)
            ->appends($queryParams);

        return Inertia::render('Forum/Index', [
            'threads' => ForumThreadResource::collection($threads),
            'categories' => ForumCategory::query()->orderBy('title')->get(),
            'queryParams' => $queryParams,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreForumThreadRequest $request)
    {
        $user = $request->user();

        $thread = $user->threads()->create([
            'title' => $request->safe()->title,
            'body' => $request->safe()->body,
            'forum_category_id' => $request->safe()->categoryId,
            'latest_posted_at' => now(),
            'published_at' => $user->hasRole([RoleType::ADMIN, RoleType::STAFF]) ? now() : null,
        ]);

        $thread->followers()->attach($request->user());

        ConvertTemporaryMedia::run($thread, 'attachments', $request->draftId);

        // Notify admins if thread requires approval
        if (! $thread->published_at) {
            $this->notifyAdmins($thread);
        }

        return redirect()->route('threads.show', $thread);
    }

    private function notifyAdmins(ForumThread $thread): void
    {
        $admins = User::role('admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new ForumThreadApprovalRequestNotification($thread));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ForumThread $forumThread)
    {
        $forumThread->increment('view_count');

        return Inertia::render('Forum/Show', [
            'thread' => ForumThreadResource::make($forumThread
                ->loadCount('posts')
                ->load([
                    'followers',
                    'posts' => function ($query) {
                        $query->where('parent_id', null)->oldest('created_at');
                    },
                    'posts.user',
                    'posts.likes',
                    'posts.replies' => fn ($query) => $query->oldest('created_at'),
                    'posts.replies.user',
                    'posts.replies.likes',
                    'user',
                    'category',
                    'latestPost',
                ])),
            'categories' => ForumCategory::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateForumThreadRequest $request, ForumThread $forumThread)
    {
        $this->authorize('update', $forumThread);

        $forumThread->update([
            'title' => $request->safe()->title,
            'body' => $request->safe()->body,
            'forum_category_id' => $request->safe()->categoryId,
        ]);

        ConvertTemporaryMedia::run($forumThread, 'attachments', $request->draftId);

        return redirect()->route('threads.show', $forumThread);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ForumThread $forumThread)
    {
        DB::transaction(function () use ($forumThread) {
            $forumThread->posts()->delete();
            $forumThread->delete();
        });

        return redirect()->route('threads.index');
    }
}

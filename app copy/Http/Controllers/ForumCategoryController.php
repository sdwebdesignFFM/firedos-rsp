<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForumCategoryRequest;
use App\Http\Requests\UpdateForumCategoryRequest;
use App\Http\Resources\ForumThreadResource;
use App\Models\ForumCategory;
use App\Models\ForumThread;
use Inertia\Inertia;

class ForumCategoryController extends Controller
{
    public function store(StoreForumCategoryRequest $request)
    {
        $this->authorize('create', ForumCategory::class);

        $category = ForumCategory::create($request->validated());

        return to_route('forum-categories.show', $category);
    }

    public function show(ForumCategory $forumCategory)
    {
        return Inertia::render('Forum/Index', [
            'threads' => ForumThreadResource::collection(
                ForumThread::with(['category', 'user', 'latestPost.user'])
                    ->where('forum_category_id', $forumCategory->id)
                    ->published()
                    ->withCount('posts')
                    ->latest()
                    ->paginate()
            ),
            'categories' => ForumCategory::latest()->get(),
            'activeCategory' => $forumCategory,
        ]);
    }

    public function destroy(ForumCategory $forumCategory)
    {
        $this->authorize('delete', $forumCategory);

        $forumCategory->delete();

        return to_route('threads.index');
    }
}

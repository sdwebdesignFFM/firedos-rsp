<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForumCategoryRequest;
use App\Http\Requests\UpdateForumCategoryRequest;
use App\Models\ForumCategory;
use App\Models\ForumThread;
use Inertia\Inertia;

class ForumCategoryController extends Controller
{
    public function __invoke(ForumCategory $forumCategory)
    {
        return Inertia::render('Forum/Index', [
            'threads' => ForumThread::with(['category', 'user', 'latestPost.user'])
                ->where('forum_category_id', $forumCategory->id)
                ->withCount('posts')
                ->latest()
                ->get(),
            'categories' => ForumCategory::all(),
        ]);
    }
}

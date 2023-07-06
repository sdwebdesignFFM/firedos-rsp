<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\ForumPost;
use App\Models\StickyNote;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Relation::enforceMorphMap([
            'sticky_note' => StickyNote::class,
            'comment' => Comment::class,
            'post' => ForumPost::class,
        ]);
    }
}

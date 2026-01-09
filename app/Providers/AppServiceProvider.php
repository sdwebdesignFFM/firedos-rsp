<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\File;
use App\Models\Folder;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\Group;
use App\Models\Order;
use App\Models\Organization;
use App\Models\Product;
use App\Models\StickyNote;
use App\Models\TemporaryMedia;
use App\Models\TradeShowRequestMaterial;
use App\Models\User;
use App\Services\DeepLService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(DeepLService::class, function () {
            return new DeepLService(config('services.deepl.key'));
        });

        if ($this->app->environment('local')) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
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
            'thread' => ForumThread::class,
            'file' => File::class,
            'folder' => Folder::class,
            'product' => Product::class,
            'user' => User::class,
            'group' => Group::class,
            'temporary_media' => TemporaryMedia::class,
            'order' => Order::class,
            'organization' => Organization::class,
            'trade_show_request_material' => TradeShowRequestMaterial::class,
        ]);

        Password::defaults(function () {
            return Password::min(12)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        // Model::shouldBeStrict();
    }
}

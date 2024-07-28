<?php

namespace App\Http\Middleware;

use App\Http\Resources\ConversationResource;
use App\Http\Resources\UserResource;
use App\Models\Calendar;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tightenco\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $data = [];

        if (auth()->check()) {
            $data['calendars'] = Calendar::all();
            $data['conversations'] = ConversationResource::collection(
                $request->user()
                    ?->conversations()
                    ->withParticipants()
                    ->withLatestMessage()
                    ->latest('updated_at')
                    ->get() ?? []
            );
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user() ? UserResource::make($request->user()?->load(['userSettings', 'organization'])) : null,
            ],
            'permissions' => $request->user()?->getAllPermissions()->pluck('name') ?? [],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
            ],
            'ziggy' => function () use ($request) {
                return array_merge((new Ziggy)->toArray(), [
                    'location' => $request->url(),
                ]);
            },
            ...$data,
        ]);
    }
}

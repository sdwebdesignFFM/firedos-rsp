<?php

namespace App\Http\Middleware;

use App\Http\Resources\ConversationResource;
use App\Http\Resources\UserResource;
use App\Models\Calendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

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
            // Calendars are cached for 5 minutes
            $data['calendars'] = fn() => Cache::remember(
                key: 'accessible-calendars-' . auth()->id(),
                ttl: 5 * 60,
                callback: function () {
                    return Calendar::accessibleCalendars()->get([
                        'id',
                        'title',
                        'type',
                    ]);
                }
            );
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
                'user' => $request->user() ? UserResource::make($request->user()?->load(['userSettings', 'organization', 'organization.organizationBudgetForCurrentYear'])) : null,
            ],
            'permissions' => $request->user()?->getAllPermissions()->pluck('name') ?? [],
            'flash' => [
                'message' => fn() => $request->session()->get('message'),
            ],
            'csrf_token' => csrf_token(),
            ...$data,
        ]);
    }
}

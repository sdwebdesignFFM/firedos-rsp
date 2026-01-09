<?php

namespace App\Http\Middleware;

use App\Actions\Survey\GetActiveSurveyForUser;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\SurveyPopupResource;
use App\Http\Resources\UserResource;
use App\Models\Calendar;
use App\Models\ForumThread;
use App\Models\StickyNote;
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
    public function version(Request $request): ?string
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
            $data['calendars'] = fn () => Cache::remember(
                key: 'accessible-calendars-'.auth()->id(),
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

            // Pending sticky notes and forum threads for admins
            if ($request->user()?->hasRole('admin')) {
                $pendingStickyNotes = StickyNote::where('is_public', false)
                    ->with(['user', 'board'])
                    ->latest()
                    ->limit(10)
                    ->get()
                    ->map(fn ($note) => [
                        'id' => $note->id,
                        'type' => 'sticky_note',
                        'title' => $note->title,
                        'user_name' => $note->user->name,
                        'board_name' => $note->board->name,
                        'created_at' => $note->created_at,
                        'url' => route('sticky-notes.show', $note),
                    ]);

                $pendingForumThreads = ForumThread::whereNull('published_at')
                    ->with(['user', 'category'])
                    ->latest()
                    ->limit(10)
                    ->get()
                    ->map(fn ($thread) => [
                        'id' => $thread->id,
                        'type' => 'forum_thread',
                        'title' => $thread->title,
                        'user_name' => $thread->user->name,
                        'category_name' => $thread->category->title,
                        'created_at' => $thread->created_at,
                        'url' => route('threads.show', $thread),
                    ]);

                $data['pendingApprovals'] = $pendingStickyNotes->concat($pendingForumThreads)
                    ->sortByDesc('created_at')
                    ->take(10)
                    ->values();
                $data['pendingApprovalsCount'] = StickyNote::where('is_public', false)->count() + ForumThread::whereNull('published_at')->count();
            }

            // Active survey for the user
            $activeSurvey = GetActiveSurveyForUser::run($request->user());
            if ($activeSurvey) {
                $data['activeSurvey'] = SurveyPopupResource::make($activeSurvey);
            }
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user() ? UserResource::make($request->user()?->load(['userSettings', 'organization', 'organization.organizationBudgetForCurrentYear'])) : null,
            ],
            'permissions' => $request->user()?->getAllPermissions()->pluck('name') ?? [],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
            ],
            'csrf_token' => csrf_token(),
            ...$data,
        ]);
    }
}

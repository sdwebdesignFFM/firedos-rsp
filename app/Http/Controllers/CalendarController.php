<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalendarRequest;
use App\Http\Resources\CalendarEventResource;
use App\Models\Calendar;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        if (request()->wantsJson()) {
            return Calendar::with('groups')->get();
        }

        return inertia('Calendar/Index', [
            'calendars' => Calendar::with('groups')->get(),
        ]);
    }

    public function show(Request $request, Calendar $calendar)
    {
        $this->authorize('view', $calendar);

        $this->validate($request, [
            'selectedMonth' => 'nullable|date_format:Y-m-d',
        ]);

        $monthlyEvents = $calendar->events()
            ->whereBetween('starts_at', [
                $request->date('selectedMonth')?->startOfMonth() ?? now()->startOfMonth(),
                $request->date('selectedMonth')?->endOfMonth() ?? now()->endOfMonth(),
            ])
            ->get();

        $upcomingEvents = CalendarEventResource::collection(
            $calendar->events()
                ->with(['invitees', 'creator'])
                ->whereDate('starts_at', '>', now())
                ->orderBy('starts_at')
                ->take(5)
                ->get()
        );

        return inertia('Calendar/Upcoming', [
            'calendar' => $calendar,
            'monthlyEvents' => $monthlyEvents,
            'upcomingEvents' => $upcomingEvents,
            'date' => now()->toDateString(),
            'selectedMonth' => $request->date('selectedMonth')?->toDateString(),
        ]);
    }

    public function update(CalendarRequest $request, Calendar $calendar)
    {
        $this->authorize('update', $calendar);

        $calendar->groups()->sync($request->groupIds);

        return redirect()->back();
    }
}

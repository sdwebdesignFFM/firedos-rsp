<?php

namespace App\Http\Controllers;

use App\Models\Calendar;
use App\Models\Enums\CalendarType;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        if (request()->wantsJson()) {
            return Calendar::all();
        }

        return inertia('Calendar/Index', [
            'calendars' => Calendar::all(),
        ]);
    }

    public function show(Request $request, Calendar $calendar)
    {
        $this->validate($request, [
            'selectedMonth' => 'nullable|date_format:Y-m-d',
        ]);

        $monthlyEvents = $calendar->events()
            ->whereBetween('starts_at', [
                $request->date('selectedMonth')?->startOfMonth() ?? now()->startOfMonth(),
                $request->date('selectedMonth')?->endOfMonth() ?? now()->endOfMonth(),
            ])
            ->get();

        $upcomingEvents = $calendar->events()
            ->with('invitees:name,email')
            ->whereDate('starts_at', '>', now())
            ->orderBy('starts_at')
            ->take(5)
            ->get();

        return inertia('Calendar/Upcoming', [
            'calendar' => $calendar,
            'monthlyEvents' => $monthlyEvents,
            'upcomingEvents' => $upcomingEvents,
            'date' => now()->toDateString(),
            'selectedMonth' => $request->date('selectedMonth')?->toDateString(),
        ]);
    }
}

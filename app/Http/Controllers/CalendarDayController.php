<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetCalendarDateRequest;
use App\Models\Calendar;

class CalendarDayController extends Controller
{
    public function __invoke(GetCalendarDateRequest $request, Calendar $calendar, int $year, int $month, int $day)
    {
        $date = now()->setDate($year, $month, $day) ?? now();

        $events = $calendar->events()
            ->where('user_id', $request->user()->id)
            ->whereDate('starts_at', $date)
            ->get();

        $upcomingEvents = $calendar->events()
            ->where('user_id', $request->user()->id)
            ->whereDate('starts_at', '>', now())
            ->orderBy('starts_at')
            ->take(5)
            ->get();

        return inertia('Calendar/Day', [
            'calendar' => $calendar,
            'events' => $events,
            'upcomingEvents' => $upcomingEvents,
            'date' => $date->toDateString(),
        ]);
    }
}

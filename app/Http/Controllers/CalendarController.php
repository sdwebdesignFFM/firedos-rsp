<?php

namespace App\Http\Controllers;

use App\Models\Calendar;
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
        $date = now();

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

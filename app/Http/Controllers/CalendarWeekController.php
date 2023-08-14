<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetCalendarDateRequest;
use App\Models\Calendar;

class CalendarWeekController extends Controller
{
    public function __invoke(GetCalendarDateRequest $request, Calendar $calendar, int $year, int $month, int $day)
    {
        $firstDayOfWeek = now()
            ->setDate($year, $month, $day)->startOfWeek() ??
            now()->startOfWeek();
        $lastDayOfWeek = $firstDayOfWeek->copy()->endOfWeek() ??
            now()->endOfWeek();

        $events = $calendar->events()
            ->where('user_id', $request->user()->id)
            ->whereBetween('starts_at', [$firstDayOfWeek, $lastDayOfWeek])
            ->get();

        return inertia('Calendar/Week', [
            'calendar' => $calendar,
            'events' => $events,
            'date' => $firstDayOfWeek->toDateString(),
        ]);
    }
}

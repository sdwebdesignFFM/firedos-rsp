<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetCalendarDateRequest;
use App\Models\Calendar;
use Illuminate\Http\Request;

class CalendarMonthController extends Controller
{
    public function __invoke(GetCalendarDateRequest $request, Calendar $calendar, int $year, int $month, int $day)
    {
        $firstDayOfMonth = now()->setDate($year, $month, $day)->startOfMonth() ??
            now()->startOfMonth();
        $lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth() ??
            now()->endOfMonth();

        $events = $calendar->events()
            ->where('user_id', $request->user()->id)
            ->whereBetween('starts_at', [$firstDayOfMonth, $lastDayOfMonth])
            ->orderBy('starts_at')
            ->get();

        return inertia('Calendar/Month', [
            'calendar' => $calendar,
            'events' => $events,
            'date' => $firstDayOfMonth->toDateString(),
        ]);
    }
}

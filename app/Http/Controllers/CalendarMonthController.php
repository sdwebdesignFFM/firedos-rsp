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
        $startOfWeek = $firstDayOfMonth->copy()->startOfWeek();
        $lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth() ??
            now()->endOfMonth();
        $endOfWeek = $lastDayOfMonth->copy()->endOfWeek();

        $events = $calendar->events()
            ->where('user_id', $request->user()->id)
            ->whereBetween('starts_at', [$startOfWeek, $endOfWeek])
            ->orderBy('starts_at')
            ->get();

        return inertia('Calendar/Month', [
            'calendar' => $calendar,
            'events' => $events,
            'date' => $firstDayOfMonth->toDateString(),
        ]);
    }
}

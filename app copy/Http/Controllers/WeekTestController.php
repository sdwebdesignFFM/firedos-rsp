<?php

namespace App\Http\Controllers;

use App\Models\Calendar;
use App\Models\Enums\CalendarViewType;
use Illuminate\Http\Request;

class WeekTestController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Calendar $calendar, CalendarViewType $viewType)
    {
        return inertia('Calendar/Show', [
            'calendar' => $calendar,
            'viewType' => $viewType,
        ]);
    }
}

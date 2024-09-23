<?php

namespace App\Http\Controllers;

use App\Models\Calendar;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;

class ApprovedCalendarEventController extends Controller
{
    public function __invoke(Request $request, Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('approve', $event);

        $event->approve();

        if ($request->wantsJson()) {
            return response()->noContent();
        }

        return redirect()->back();
    }
}

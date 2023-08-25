<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Calendar;

class CalendarEventController extends Controller
{
    public function store(EventRequest $request, Calendar $calendar)
    {
        $calendar->events()->create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        return back();
    }
}

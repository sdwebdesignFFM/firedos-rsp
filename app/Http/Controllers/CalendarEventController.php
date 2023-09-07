<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class CalendarEventController extends Controller
{
    public function index(Calendar $calendar)
    {
        $events = QueryBuilder::for($calendar->events())
            ->allowedFilters([
                AllowedFilter::scope('between')
            ])
            ->get();

        return $events;
    }

    public function store(EventRequest $request, Calendar $calendar)
    {
        $calendar->events()->create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        return back();
    }

    public function update(EventRequest $request, Calendar $calendar, CalendarEvent $event)
    {
        $event->update($request->validated());

        return back();
    }

    public function destroy(Calendar $calendar, CalendarEvent $event)
    {
        $event->delete();

        return back();
    }
}

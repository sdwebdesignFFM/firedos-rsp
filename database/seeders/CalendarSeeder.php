<?php

namespace Database\Seeders;

use App\Models\Calendar;
use App\Models\CalendarEvent;
use Illuminate\Database\Seeder;

class CalendarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Calendar::factory(2)
            ->has(CalendarEvent::factory()->count(3), 'events')
            ->sequence(
                ['title' => 'Fairs'],
                ['title' => 'Webinars/Trainings'],
            )
            ->create();
    }
}

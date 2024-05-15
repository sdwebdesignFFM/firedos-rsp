<?php

namespace Database\Seeders;

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class CalendarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment(['local'])) {
            $users = User::all();

            Calendar::factory(2)
                ->has(CalendarEvent::factory()->recycle($users)->count(3), 'events')
                ->sequence(
                    ['title' => 'Fairs'],
                    ['title' => 'Webinars/Trainings'],
                )
                ->create();
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $board = Board::updateOrCreate([
            'title' => 'Pinboard',
        ]);

        if (app()->environment(['local'])) {
            $users = User::all();

            StickyNote::withoutEvents(function () use ($board, $users) {
                StickyNote::factory()->count(50)->recycle($users)->create([
                    'board_id' => $board->id,
                    'type' => StickyNoteType::NOTE,
                    'color' => 'bg-white',
                ]);
            });
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $board = Board::create([
            'title' => 'Pinboard',
        ]);

        StickyNote::withoutEvents(function () use ($board) {
            StickyNote::factory()->count(50)->create([
                'board_id' => $board->id,
                'type' => StickyNoteType::NOTE,
                'color' => 'bg-white',
            ]);
        });
    }
}

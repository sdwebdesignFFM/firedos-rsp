<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conversationOwner = User::factory()->create();
        $conversationParticipant = User::factory()->create();

        Conversation::factory(4)
            ->has(Message::factory()->for($conversationOwner, 'sender'))
            ->has(Message::factory()->for($conversationParticipant, 'sender'))
            ->create();
    }
}

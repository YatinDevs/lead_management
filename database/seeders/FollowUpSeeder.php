<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FollowUp;
use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;

class FollowUpSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();
        $users = User::all();
        
        $priorities = ['high', 'medium', 'low'];
        $statuses = ['pending', 'in_progress', 'closed'];
        
        foreach ($clients as $client) {
            $followUpCount = rand(1, 4);
            
            for ($i = 0; $i < $followUpCount; $i++) {
                $scheduledAt = Carbon::now()->addDays(rand(-15, 15));
                
                FollowUp::create([
                    'client_id' => $client->id,
                    'priority' => $priorities[array_rand($priorities)],
                    'status' => $statuses[array_rand($statuses)],
                    'notes' => $this->generateFollowUpNotes(),
                    'scheduled_at' => $scheduledAt,
                    'user_id' => $users->random()->id,
                    'created_at' => $scheduledAt->copy()->subDays(rand(1, 5)),
                    'updated_at' => $scheduledAt->copy()->subDays(rand(0, 3)),
                ]);
            }
        }
    }
    
    private function generateFollowUpNotes(): string
    {
        $notes = [
            'Follow up on proposal sent last week.',
            'Check if client has reviewed the contract.',
            'Discuss implementation timeline.',
            'Address questions about service features.',
            'Negotiate pricing and payment terms.',
            'Provide additional references as requested.',
            'Schedule project kickoff meeting.',
            'Review feedback on initial deliverables.',
            'Discuss expansion opportunities.',
            'Renewal discussion for current contract.',
        ];
        
        return $notes[array_rand($notes)];
    }
}
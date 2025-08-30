<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ColdCall;
use App\Models\Client;
use App\Models\User;

class ColdCallSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();
        $users = User::where('role_id', 3)->get(); // Agents only
        
        $statuses = ['interested', 'not_interested', 'maybe', 'call_back', 'no_response'];
        
        foreach ($clients as $client) {
            $callCount = rand(1, 3);
            
            for ($i = 0; $i < $callCount; $i++) {
                ColdCall::create([
                    'client_id' => $client->id,
                    'status' => $statuses[array_rand($statuses)],
                    'notes' => $this->generateCallNotes(),
                    'call_back_time' => rand(0, 1) ? now()->addDays(rand(1, 7)) : null,
                    'user_id' => $users->random()->id,
                    'created_at' => now()->subDays(rand(0, 30)),
                    'updated_at' => now()->subDays(rand(0, 30)),
                ]);
            }
        }
    }
    
    private function generateCallNotes(): string
    {
        $notes = [
            'Client asked for more information about pricing.',
            'Discussed project requirements in detail.',
            'Client was busy, promised to call back later.',
            'Not interested at this time but open to future opportunities.',
            'Requested proposal document.',
            'Interested but needs to discuss with team.',
            'Asked for case studies and references.',
            'Wants to schedule a demo meeting.',
            'Budget constraints mentioned.',
            'Happy with current provider but open to switch if better offer.',
        ];
        
        return $notes[array_rand($notes)];
    }
}
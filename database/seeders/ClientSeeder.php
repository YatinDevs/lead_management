<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Service;
use Carbon\Carbon;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '+1-555-0101',
                'company' => 'Tech Solutions Inc.',
                'address' => '123 Main St, New York, NY 10001',
                'notes' => 'Interested in website redesign. Prefers monthly payments.',
                'priority' => 'high',
                'source' => 'Website Contact Form',
                'last_follow_up' => Carbon::now()->subDays(2),
                'next_follow_up' => Carbon::now()->addDays(3),
                'status' => 'interested',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@example.com',
                'phone' => '+1-555-0102',
                'company' => 'Marketing Pro',
                'address' => '456 Oak Ave, Los Angeles, CA 90001',
                'notes' => 'Needs digital marketing campaign for new product launch.',
                'priority' => 'medium',
                'source' => 'Referral',
                'last_follow_up' => Carbon::now()->subDays(5),
                'next_follow_up' => Carbon::now()->addDays(2),
                'status' => 'contacted',
            ],
            [
                'name' => 'Robert Brown',
                'email' => 'robert.b@example.com',
                'phone' => '+1-555-0103',
                'company' => 'Brown Enterprises',
                'address' => '789 Pine Rd, Chicago, IL 60007',
                'notes' => 'Looking for mobile app development. Budget: $25k-30k.',
                'priority' => 'high',
                'source' => 'Trade Show',
                'last_follow_up' => Carbon::now()->subDays(1),
                'next_follow_up' => Carbon::now()->addDays(1),
                'status' => 'interested',
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.d@example.com',
                'phone' => '+1-555-0104',
                'company' => 'Davis Consulting',
                'address' => '321 Elm St, Houston, TX 77001',
                'notes' => 'Interested in cloud migration services.',
                'priority' => 'medium',
                'source' => 'Google Ads',
                'last_follow_up' => Carbon::now()->subDays(7),
                'next_follow_up' => null,
                'status' => 'not_interested',
            ],
            [
                'name' => 'Michael Wilson',
                'email' => 'michael.w@example.com',
                'phone' => '+1-555-0105',
                'company' => 'Wilson Tech',
                'address' => '654 Cedar Ln, Phoenix, AZ 85001',
                'notes' => 'Needs IT consulting for infrastructure upgrade.',
                'priority' => 'low',
                'source' => 'Email Campaign',
                'last_follow_up' => Carbon::now()->subDays(3),
                'next_follow_up' => Carbon::now()->addDays(4),
                'status' => 'contacted',
            ],
            [
                'name' => 'Jessica Miller',
                'email' => 'jessica.m@example.com',
                'phone' => '+1-555-0106',
                'company' => 'Miller Designs',
                'address' => '987 Birch Blvd, Philadelphia, PA 19019',
                'notes' => 'Onboarded client. Project kickoff next week.',
                'priority' => 'medium',
                'source' => 'Referral',
                'last_follow_up' => Carbon::now()->subDays(1),
                'next_follow_up' => null,
                'status' => 'onboarded',
            ],
        ];

        $services = Service::all();

        foreach ($clients as $clientData) {
            $client = Client::create($clientData);
            
            // Attach random services to clients
            $randomServices = $services->random(rand(1, 3))->pluck('id');
            $client->services()->attach($randomServices);
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'WhatsApp API', 'description' => 'WhatsApp Business API integration'],
            ['name' => 'SMS API', 'description' => 'Bulk SMS API services'],
            ['name' => 'Website Development', 'description' => 'Custom website development'],
            ['name' => 'Software Development', 'description' => 'Custom software solutions'],
            ['name' => 'Marketing Agency', 'description' => 'Digital marketing services'],
            ['name' => 'Internships', 'description' => 'Software development internships'],
            ['name' => 'Courses', 'description' => 'Software development courses'],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KYCDetail;
use App\Models\Client;

class KYCDetailSeeder extends Seeder
{
    public function run(): void
    {   
        $clients = Client::where('status', 'onboarded')->get();
        
        foreach ($clients as $client) {
            KYCDetail::create([
                'client_id' => $client->id,
                'gst_number' => 'GST' . rand(1000000, 9999999) . 'Z',
                'company_name' => $client->company,
                'company_address' => $client->address,
                'authorized_person_name' => $client->name,
                'authorized_person_phone' => $client->phone,
                'authorized_person_email' => $client->email,
                'coordinator_name' => $this->generateRandomName(),
                'coordinator_phone' => '+1-555-' . sprintf('%04d', rand(1000, 9999)),
                'coordinator_email' => 'coordinator@' . strtolower(str_replace(' ', '', $client->company)) . '.com',
                'service_details' => $this->generateServiceDetails($client),
            ]);
        }
    }
    
    private function generateRandomName(): string
    {
        $firstNames = ['James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }
    
    private function generateServiceDetails($client): string
    {
        $services = $client->services;
        $details = [];
        
        foreach ($services as $service) {
            $details[] = "• {$service->name}: " . $this->generateServiceDescription($service->name);
        }
        
        return implode("\n", $details);
    }
    
    private function generateServiceDescription($serviceName): string
    {
        $descriptions = [
            'Website Development' => 'Responsive website with CMS integration, 12-month support',
            'Software Development' => 'Cross-platform app with backend API, 6-month warranty',
            'Marketing Agency' => '3-month campaign with SEO and social media management',
            'SMS API'  => 'Bulk SMS API services',
            'WhatsApp API' => 'WhatsApp Business API integration',
            'Internships' => 'Software development internships',
            'Courses' => 'Software development courses'
        ];
        
        return $descriptions[$serviceName] ?? 'Custom service package';
    }
}
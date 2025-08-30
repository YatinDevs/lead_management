<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use App\Models\Client;
use App\Models\Service;
use App\Models\ColdCall;
use App\Models\FollowUp;
use App\Models\KYCDetail;
use App\Models\Invoice;
use Carbon\Carbon;

class LeadManagementSystemSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles with Permissions
        $adminRole = Role::create([
            'name' => 'Administrator',
            'permissions' => json_encode([
                'view_clients', 'manage_clients',
                'view_services', 'manage_services',
                'view_cold_calls', 'manage_cold_calls',
                'view_follow_ups', 'manage_follow_ups',
                'view_kyc_details', 'manage_kyc_details',
                'view_invoices', 'manage_invoices',
                'view_users', 'manage_users',
                'view_roles', 'manage_roles',
            ])
        ]);

        $salesManagerRole = Role::create([
            'name' => 'Sales Manager',
            'permissions' => json_encode([
                'view_clients', 'manage_clients',
                'view_services', 'manage_services',
                'view_cold_calls', 'manage_cold_calls',
                'view_follow_ups', 'manage_follow_ups',
                'view_kyc_details', 'manage_kyc_details',
                'view_invoices', 'manage_invoices',
            ])
        ]);

        $salesAgentRole = Role::create([
            'name' => 'Sales Agent',
            'permissions' => json_encode([
                'view_clients', 'manage_clients',
                'view_cold_calls', 'manage_cold_calls',
                'view_follow_ups', 'manage_follow_ups',
            ])
        ]);

        $accountantRole = Role::create([
            'name' => 'Accountant',
            'permissions' => json_encode([
                'view_clients',
                'view_kyc_details', 'manage_kyc_details',
                'view_invoices', 'manage_invoices',
            ])
        ]);

        // Create Users with different roles
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role_id' => $adminRole->id,
        ]);

        $salesManager = User::create([
            'name' => 'Sales Manager',
            'email' => 'salesmanager@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role_id' => $salesManagerRole->id,
        ]);

        $salesAgent1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role_id' => $salesAgentRole->id,
        ]);

        $salesAgent2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role_id' => $salesAgentRole->id,
        ]);

        $accountant = User::create([
            'name' => 'Accountant User',
            'email' => 'accountant@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role_id' => $accountantRole->id,
        ]);

        // Create Services based on your business
        $services = [
            [
                'name' => 'WhatsApp API',
                'description' => 'WhatsApp Business API integration for marketing and customer support',
            ],
            [
                'name' => 'SMS API',
                'description' => 'Bulk SMS API services for marketing and notifications',
            ],
            [
                'name' => 'Website Development',
                'description' => 'Custom website development with responsive design',
            ],
            [
                'name' => 'Software Development',
                'description' => 'Custom software solutions for business processes',
            ],
            [
                'name' => 'Marketing Agency',
                'description' => 'Digital marketing services including SEO and social media',
            ],
            [
                'name' => 'Internships',
                'description' => 'Training and internship programs for students',
            ],
            [
                'name' => 'Courses',
                'description' => 'Professional courses and certification programs',
            ],
            [
                'name' => 'GST Registration',
                'description' => 'GST registration and compliance services',
            ],
            [
                'name' => 'Company Incorporation',
                'description' => 'Private limited company registration services',
            ],
            [
                'name' => 'Trademark Registration',
                'description' => 'Trademark registration and protection services',
            ],
            [
                'name' => 'Accounting Services',
                'description' => 'Bookkeeping and accounting services for businesses',
            ],
        ];

        $createdServices = [];
        foreach ($services as $serviceData) {
            $createdServices[] = Service::create($serviceData);
        }

        // Create Clients with different statuses
        $clients = [
            [
                'name' => 'ABC Enterprises',
                'email' => 'abc@example.com',
                'phone' => '9876543210',
                'company' => 'ABC Enterprises Pvt Ltd',
                'address' => '123 Main Street, Mumbai, Maharashtra',
                'notes' => 'Interested in GST and Company Registration. Follow up next week.',
                'priority' => 'high',
                'source' => 'Website',
                'status' => 'interested',
                'last_follow_up' => now()->subDays(2),
                'next_follow_up' => now()->addDays(5),
            ],
            [
                'name' => 'XYZ Corporation',
                'email' => 'xyz@example.com',
                'phone' => '8765432109',
                'company' => 'XYZ Corporation',
                'address' => '456 Business Park, Delhi',
                'notes' => 'Requires trademark registration urgently. High budget.',
                'priority' => 'high',
                'source' => 'Referral',
                'status' => 'contacted',
                'last_follow_up' => now()->subDays(1),
                'next_follow_up' => now()->addDays(2),
            ],
            [
                'name' => 'PQR Industries',
                'email' => 'pqr@example.com',
                'phone' => '7654321098',
                'company' => 'PQR Industries',
                'address' => '789 Industrial Area, Bangalore',
                'notes' => 'Looking for accounting services. Medium priority.',
                'priority' => 'medium',
                'source' => 'Cold Calling',
                'status' => 'new',
                'last_follow_up' => null,
                'next_follow_up' => null,
            ],
            [
                'name' => 'LMN Traders',
                'email' => 'lmn@example.com',
                'phone' => '6543210987',
                'company' => 'LMN Traders',
                'address' => '321 Trade Center, Chennai',
                'notes' => 'Not interested at the moment. Try again next quarter.',
                'priority' => 'low',
                'source' => 'Exhibition',
                'status' => 'not_interested',
                'last_follow_up' => now()->subDays(7),
                'next_follow_up' => null,
            ],
            [
                'name' => 'EFG Services',
                'email' => 'efg@example.com',
                'phone' => '5432109876',
                'company' => 'EFG Services Pvt Ltd',
                'address' => '654 Service Road, Hyderabad',
                'notes' => 'Onboarded for multiple services. Regular client.',
                'priority' => 'medium',
                'source' => 'Website',
                'status' => 'onboarded',
                'last_follow_up' => now()->subDays(10),
                'next_follow_up' => now()->addDays(30),
            ],
            [
                'name' => 'Tech Innovators',
                'email' => 'tech@example.com',
                'phone' => '4321098765',
                'company' => 'Tech Innovators Inc.',
                'address' => '987 Tech Park, Pune',
                'notes' => 'Interested in WhatsApp API for customer support.',
                'priority' => 'high',
                'source' => 'Website',
                'status' => 'interested',
                'last_follow_up' => now()->subDays(3),
                'next_follow_up' => now()->addDays(4),
            ],
            [
                'name' => 'Digital Solutions',
                'email' => 'digital@example.com',
                'phone' => '3210987654',
                'company' => 'Digital Solutions Ltd.',
                'address' => '654 Digital Avenue, Gurgaon',
                'notes' => 'Looking for SMS API services for marketing campaigns.',
                'priority' => 'medium',
                'source' => 'Referral',
                'status' => 'contacted',
                'last_follow_up' => now()->subDays(1),
                'next_follow_up' => now()->addDays(3),
            ],
        ];

        $createdClients = [];
        foreach ($clients as $clientData) {
            $createdClients[] = Client::create($clientData);
        }

        // Create Cold Calls
        $coldCalls = [
            [
                'client_id' => $createdClients[0]->id,
                'status' => 'interested',
                'notes' => 'Client was very responsive and asked for a detailed proposal. Send quote by tomorrow.',
                'call_back_time' => now()->addDays(3),
                'user_id' => $salesAgent1->id,
                'created_at' => now()->subDays(5),
            ],
            [
                'client_id' => $createdClients[1]->id,
                'status' => 'call_back',
                'notes' => 'Client was in a meeting, asked to call back tomorrow at 3 PM.',
                'call_back_time' => now()->addDay()->setTime(15, 0),
                'user_id' => $salesAgent2->id,
                'created_at' => now()->subDays(2),
            ],
            [
                'client_id' => $createdClients[2]->id,
                'status' => 'no_response',
                'notes' => 'No answer after multiple attempts. Try again next week.',
                'call_back_time' => now()->addDays(7),
                'user_id' => $salesAgent1->id,
                'created_at' => now()->subDays(4),
            ],
            [
                'client_id' => $createdClients[3]->id,
                'status' => 'not_interested',
                'notes' => 'Client said they already have a service provider. Follow up in 3 months.',
                'call_back_time' => now()->addMonths(3),
                'user_id' => $salesAgent2->id,
                'created_at' => now()->subDays(6),
            ],
            [
                'client_id' => $createdClients[5]->id,
                'status' => 'interested',
                'notes' => 'Client wants to integrate WhatsApp API. Technical discussion needed.',
                'call_back_time' => now()->addDays(2),
                'user_id' => $salesAgent1->id,
                'created_at' => now()->subDays(3),
            ],
            [
                'client_id' => $createdClients[6]->id,
                'status' => 'maybe',
                'notes' => 'Client needs to discuss with marketing team. Follow up next week.',
                'call_back_time' => now()->addDays(7),
                'user_id' => $salesAgent2->id,
                'created_at' => now()->subDays(1),
            ],
        ];

        foreach ($coldCalls as $coldCallData) {
            ColdCall::create($coldCallData);
        }

        // Create Follow-ups
        $followUps = [
            [
                'client_id' => $createdClients[0]->id,
                'priority' => 'high',
                'status' => 'pending',
                'notes' => 'Send proposal and follow up for signing. Important client.',
                'scheduled_at' => now()->addDays(2),
                'user_id' => $salesManager->id,
            ],
            [
                'client_id' => $createdClients[1]->id,
                'priority' => 'medium',
                'status' => 'in_progress',
                'notes' => 'Waiting for client to provide documents for trademark registration.',
                'scheduled_at' => now()->addDays(1),
                'user_id' => $salesAgent1->id,
            ],
            [
                'client_id' => $createdClients[4]->id,
                'priority' => 'low',
                'status' => 'closed',
                'notes' => 'All services delivered successfully. Client satisfied.',
                'scheduled_at' => now()->subDays(5),
                'user_id' => $salesManager->id,
            ],
            [
                'client_id' => $createdClients[5]->id,
                'priority' => 'high',
                'status' => 'pending',
                'notes' => 'Technical meeting to discuss WhatsApp API integration.',
                'scheduled_at' => now()->addDays(3),
                'user_id' => $salesAgent1->id,
            ],
        ];

        foreach ($followUps as $followUpData) {
            FollowUp::create($followUpData);
        }

        // Create KYC Details
        $kycDetails = [
            [
                'client_id' => $createdClients[0]->id,
                'gst_number' => '07AABCU9603R1ZM',
                'company_name' => 'ABC Enterprises Private Limited',
                'company_address' => '123 Main Street, Mumbai, Maharashtra - 400001',
                'authorized_person_name' => 'Rajesh Sharma',
                'authorized_person_phone' => '9876543210',
                'authorized_person_email' => 'rajesh@abc.com',
                'coordinator_name' => 'Priya Singh',
                'coordinator_phone' => '8765432109',
                'coordinator_email' => 'priya@abc.com',
                'service_details' => 'GST Registration and Company Incorporation services with documentation support.',
            ],
            [
                'client_id' => $createdClients[4]->id,
                'gst_number' => '29AAACE1234M1Z5',
                'company_name' => 'EFG Services Private Limited',
                'company_address' => '654 Service Road, Hyderabad, Telangana - 500001',
                'authorized_person_name' => 'Vikram Patel',
                'authorized_person_phone' => '5432109876',
                'authorized_person_email' => 'vikram@efg.com',
                'coordinator_name' => 'Anjali Mehta',
                'coordinator_phone' => '4321098765',
                'coordinator_email' => 'anjali@efg.com',
                'service_details' => "GST Registration\nCompany Incorporation\nTrademark Registration\nAccounting Services (Monthly)",
            ],
            [
                'client_id' => $createdClients[5]->id,
                'gst_number' => '27AATEC5678B1Z9',
                'company_name' => 'Tech Innovators Private Limited',
                'company_address' => '987 Tech Park, Pune, Maharashtra - 411001',
                'authorized_person_name' => 'Sanjay Kumar',
                'authorized_person_phone' => '4321098765',
                'authorized_person_email' => 'sanjay@techinnovators.com',
                'coordinator_name' => 'Neha Sharma',
                'coordinator_phone' => '3210987654',
                'coordinator_email' => 'neha@techinnovators.com',
                'service_details' => 'WhatsApp Business API integration with 5 numbers and automated responses.',
            ],
        ];

        $createdKycDetails = [];
        foreach ($kycDetails as $kycData) {
            $createdKycDetails[] = KYCDetail::create($kycData);
        }

        // Create Invoices
        $invoices = [
            [
                'client_id' => $createdClients[4]->id,
                'kyc_detail_id' => $createdKycDetails[1]->id,
                'invoice_number' => 'INV-2023-001',
                'amount' => 25000,
                'issue_date' => now()->subDays(15),
                'due_date' => now()->subDays(5),
                'status' => 'paid',
                'items' => json_encode([
                    ['description' => 'GST Registration', 'quantity' => 1, 'price' => 5000],
                    ['description' => 'Company Incorporation', 'quantity' => 1, 'price' => 15000],
                    ['description' => 'Trademark Registration', 'quantity' => 1, 'price' => 5000],
                ]),
            ],
            [
                'client_id' => $createdClients[4]->id,
                'kyc_detail_id' => $createdKycDetails[1]->id,
                'invoice_number' => 'INV-2023-002',
                'amount' => 10000,
                'issue_date' => now()->subDays(10),
                'due_date' => now()->addDays(5),
                'status' => 'sent',
                'items' => json_encode([
                    ['description' => 'Accounting Services - Monthly', 'quantity' => 3, 'price' => 10000],
                ]),
            ],
            [
                'client_id' => $createdClients[0]->id,
                'kyc_detail_id' => $createdKycDetails[0]->id,
                'invoice_number' => 'INV-2023-003',
                'amount' => 20000,
                'issue_date' => now()->subDays(3),
                'due_date' => now()->addDays(7),
                'status' => 'draft',
                'items' => json_encode([
                    ['description' => 'GST Registration', 'quantity' => 1, 'price' => 5000],
                    ['description' => 'Company Incorporation', 'quantity' => 1, 'price' => 15000],
                ]),
            ],
            [
                'client_id' => $createdClients[5]->id,
                'kyc_detail_id' => $createdKycDetails[2]->id,
                'invoice_number' => 'INV-2023-004',
                'amount' => 45000,
                'issue_date' => now()->subDays(2),
                'due_date' => now()->addDays(15),
                'status' => 'sent',
                'items' => json_encode([
                    ['description' => 'WhatsApp API Integration', 'quantity' => 1, 'price' => 30000],
                    ['description' => 'Technical Support (3 months)', 'quantity' => 1, 'price' => 15000],
                ]),
            ],
        ];

        foreach ($invoices as $invoiceData) {
            Invoice::create($invoiceData);
        }

        // Attach services to clients
        $createdClients[0]->services()->attach([
            $createdServices[7]->id, // GST Registration
            $createdServices[8]->id, // Company Incorporation
        ]);
        
        $createdClients[1]->services()->attach([
            $createdServices[9]->id, // Trademark Registration
        ]);
        
        $createdClients[2]->services()->attach([
            $createdServices[10]->id, // Accounting Services
        ]);
        
        $createdClients[4]->services()->attach([
            $createdServices[7]->id, // GST Registration
            $createdServices[8]->id, // Company Incorporation
            $createdServices[9]->id, // Trademark Registration
            $createdServices[10]->id, // Accounting Services
        ]);
        
        $createdClients[5]->services()->attach([
            $createdServices[0]->id, // WhatsApp API
        ]);
        
        $createdClients[6]->services()->attach([
            $createdServices[1]->id, // SMS API
        ]);

        $this->command->info('Lead Management System Seeding Completed!');
        $this->command->info('Login Credentials:');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Sales Manager: salesmanager@example.com / password');
        $this->command->info('Sales Agent 1: john@example.com / password');
        $this->command->info('Sales Agent 2: jane@example.com / password');
        $this->command->info('Accountant: accountant@example.com / password');
    }
}
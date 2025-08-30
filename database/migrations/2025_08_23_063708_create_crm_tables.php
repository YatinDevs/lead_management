<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Roles table
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('permissions')->nullable();
            $table->timestamps();
        });

        // Add role_id to users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->after('id');
        });

        // Services table
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Clients table
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('company')->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->string('source')->nullable();
            $table->timestamp('last_follow_up')->nullable();
            $table->timestamp('next_follow_up')->nullable();
            $table->enum('status', ['new', 'contacted', 'interested', 'not_interested', 'onboarded'])->default('new');
            $table->timestamps();
        });

        // Client services pivot table
        Schema::create('client_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Cold calls table
        Schema::create('cold_calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['interested', 'not_interested', 'maybe', 'call_back', 'no_response']);
            $table->text('notes')->nullable();
            $table->timestamp('call_back_time')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Follow-ups table
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->enum('priority', ['high', 'medium', 'low']);
            $table->enum('status', ['pending', 'in_progress', 'closed']);
            $table->text('notes')->nullable();
            $table->dateTime('scheduled_at');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // KYC details table
        Schema::create('kyc_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('gst_number')->nullable();
            $table->string('company_name');
            $table->text('company_address');
            $table->string('authorized_person_name');
            $table->string('authorized_person_phone');
            $table->string('authorized_person_email');
            $table->string('coordinator_name');
            $table->string('coordinator_phone');
            $table->string('coordinator_email');
            $table->text('service_details');
            $table->timestamps();
        });

        // Invoices table
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kyc_detail_id')->constrained()->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->decimal('amount', 10, 2);
            $table->date('issue_date');
            $table->date('due_date');
            $table->enum('status', ['draft', 'sent', 'paid', 'overdue']);
            $table->text('items');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('kyc_details');
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('cold_calls');
        Schema::dropIfExists('client_service');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('services');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
        Schema::dropIfExists('roles');
    }
};
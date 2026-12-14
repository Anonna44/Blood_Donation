<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'donor', 'recipient', 'hospital'])->default('donor');
            $table->string('phone')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('blood_group');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('hospital_affiliation')->nullable();
            $table->text('medical_notes')->nullable();
            $table->boolean('is_available')->default(true);
            $table->date('last_donation_date')->nullable();
            $table->timestamps();
        });

        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade');
            $table->string('blood_group');
            $table->integer('units_needed')->default(1);
            $table->text('patient_name')->nullable();
            $table->text('reason')->nullable();
            $table->text('hospital_name')->nullable();
            $table->text('hospital_address')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected, fulfilled, cancelled
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->foreignId('assigned_donor_id')->nullable()->constrained('donors');
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('donation_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->onDelete('cascade');
            $table->foreignId('request_id')->nullable()->constrained('blood_requests')->onDelete('set null');
            $table->date('donation_date');
            $table->string('blood_group');
            $table->string('units_donated');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['emergency', 'broadcast', 'info']);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
        Schema::dropIfExists('donation_history');
        Schema::dropIfExists('blood_requests');
        Schema::dropIfExists('donors');
        Schema::dropIfExists('users');
    }
};

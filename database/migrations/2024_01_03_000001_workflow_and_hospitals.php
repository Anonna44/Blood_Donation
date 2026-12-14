<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Full donation workflow + hospital network.
 *
 * Lifecycle:
 *   pending -> approved -> donor_accepted -> donated -> fulfilled
 *                                                      \-> rejected / cancelled
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------- Hospital network (real hospitals, geo-tagged) ----------
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('division');              // 8 divisions of Bangladesh
            $table->string('district');
            $table->string('address')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->enum('type', ['government', 'private', 'trust'])->default('government');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->boolean('has_blood_bank')->default(true);
            $table->boolean('is_24_7')->default(true);
            $table->unsignedInteger('beds')->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Hospital staff accounts are attached to a hospital
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('hospital_id')->nullable()->after('role')
                ->constrained('hospitals')->nullOnDelete();
        });

        Schema::table('donors', function (Blueprint $table) {
            $table->string('division')->nullable()->after('city');
        });

        // ---------- Request workflow columns ----------
        Schema::table('blood_requests', function (Blueprint $table) {
            $table->string('code', 30)->nullable()->unique()->after('id');   // public tracking code
            $table->foreignId('hospital_id')->nullable()->after('hospital_address')
                ->constrained('hospitals')->nullOnDelete();
            $table->unsignedSmallInteger('patient_age')->nullable();
            $table->string('patient_gender', 20)->nullable();
            $table->string('relation', 50)->nullable();          // relation to the patient
            $table->string('contact_phone', 30)->nullable();
            $table->string('donation_code', 10)->nullable();     // hospital verifies this at the desk
            $table->string('verification_code', 40)->nullable()->unique(); // certificate number
            $table->dateTime('appointment_at')->nullable();
            $table->timestamp('donor_accepted_at')->nullable();
            $table->timestamp('donor_declined_at')->nullable();
            $table->timestamp('donated_at')->nullable();
            $table->timestamp('hospital_verified_at')->nullable();
            $table->timestamp('donor_confirmed_at')->nullable();
            $table->timestamp('recipient_confirmed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('admin_notes')->nullable();
            $table->unsignedInteger('units_collected')->default(0);
        });

        // ---------- Immutable audit trail for every request ----------
        Schema::create('request_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_request_id')->constrained('blood_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->text('description');
            $table->timestamps();
        });

        // ---------- In-app conversation thread (family <-> donor <-> hospital <-> admin) ----------
        Schema::create('request_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_request_id')->constrained('blood_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_messages');
        Schema::dropIfExists('request_activities');
        Schema::table('blood_requests', function (Blueprint $table) {
            $table->dropColumn([
                'code', 'hospital_id', 'patient_age', 'patient_gender', 'relation',
                'contact_phone', 'donation_code', 'verification_code', 'appointment_at',
                'donor_accepted_at', 'donor_declined_at', 'donated_at', 'hospital_verified_at',
                'donor_confirmed_at', 'recipient_confirmed_at', 'rejection_reason',
                'admin_notes', 'units_collected',
            ]);
        });
        Schema::table('donors', fn (Blueprint $t) => $t->dropColumn('division'));
        Schema::table('users', fn (Blueprint $t) => $t->dropConstrainedForeignId('hospital_id'));
        Schema::dropIfExists('hospitals');
    }
};

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // ---- Notifications (Laravel database channel) ----
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // ---- Blood bank inventory ----
        Schema::create('blood_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('blood_group')->unique();
            $table->integer('units_available')->default(0);
            $table->integer('min_threshold')->default(5);   // low-stock alert level
            $table->timestamps();
        });

        // ---- Upgrade blood_requests ----
        Schema::table('blood_requests', function (Blueprint $table) {
            $table->enum('urgency', ['normal', 'urgent', 'critical'])->default('normal')->after('units_needed');
            $table->date('required_by')->nullable()->after('urgency');
        });

        // ---- Upgrade donors ----
        Schema::table('donors', function (Blueprint $table) {
            $table->integer('total_donations')->default(0)->after('last_donation_date');
        });
    }

    public function down(): void
    {
        Schema::table('donors', fn (Blueprint $t) => $t->dropColumn('total_donations'));
        Schema::table('blood_requests', fn (Blueprint $t) => $t->dropColumn(['urgency', 'required_by']));
        Schema::dropIfExists('blood_stocks');
        Schema::dropIfExists('notifications');
    }
};
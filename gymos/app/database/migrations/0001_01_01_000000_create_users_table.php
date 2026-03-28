<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // Gyms (Tenants)
        // ============================================================
        Schema::create('gyms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->json('name');                   // {"en": "...", "ar": "..."}
            $table->string('slug')->unique();
            $table->string('logo_path')->nullable();
            $table->json('settings')->default('{}'); // timezone, currency, locale, feature_flags, loyalty rules
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // ============================================================
        // Users (single table for all human actors)
        // ============================================================
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gym_id')->nullable();      // nullable for initial super-admin creation
            $table->string('type', 20)->default('staff'); // staff, trainer, member
            $table->json('name');                    // {"en": "...", "ar": "..."}
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->binary('national_id_enc')->nullable(); // AES-256 encrypted
            $table->string('password')->nullable();   // nullable for members using QR only
            $table->string('avatar_path')->nullable();
            $table->string('locale', 5)->default('en');
            $table->json('notification_prefs')->default('{}');
            $table->json('metadata')->default('{}');
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->unique(['gym_id', 'email']);
            $table->index(['gym_id', 'type']);
        });

        // ============================================================
        // Branches
        // ============================================================
        Schema::create('branches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gym_id');
            $table->json('name');                    // {"en": "...", "ar": "..."}
            $table->json('address')->default('{}');  // {line1, city, lat, lng}
            $table->string('phone', 20)->nullable();
            $table->json('settings')->default('{}'); // operating_hours, capacity, check_in_rules
            $table->uuid('manager_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->foreign('manager_id')->references('id')->on('users')->onDelete('set null');
            $table->index('gym_id');
        });

        // ============================================================
        // Scanner Devices
        // ============================================================
        Schema::create('scanner_devices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('branch_id');
            $table->string('device_name');
            $table->string('location_label')->nullable();
            $table->string('cert_fingerprint')->nullable();
            $table->unsignedBigInteger('api_token_id')->nullable();
            $table->timestamp('last_ping_at')->nullable();
            $table->string('firmware_version', 50)->nullable();
            $table->string('status', 20)->default('active'); // active, revoked
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
        });

        // ============================================================
        // Staff Profiles
        // ============================================================
        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('gym_id');
            $table->uuid('branch_id');
            $table->string('employment_type', 20)->default('full-time'); // full-time, part-time, contractor
            $table->date('hire_date')->nullable();
            $table->json('commission_rate')->default('{}'); // rules per sale type
            $table->json('leave_balance')->default('{}');   // {annual: 21, sick: 10, ...}
            $table->string('status', 20)->default('active'); // active, on-leave, terminated
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->index('gym_id');
        });

        // ============================================================
        // Trainers
        // ============================================================
        Schema::create('trainers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('gym_id');
            $table->json('branch_ids')->default('[]');      // assigned branches
            $table->json('bio')->default('{}');              // {"en": "...", "ar": "..."}
            $table->json('certifications')->default('[]');   // [{name, issuer, expiry_date}]
            $table->json('specializations')->default('[]');  // tags array
            $table->integer('max_trainees')->default(20);
            $table->json('availability')->default('{}');     // weekly time slots
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->index('gym_id');
        });

        // ============================================================
        // Members
        // ============================================================
        Schema::create('members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('gym_id');
            $table->uuid('branch_id');
            $table->uuid('trainer_id')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender', 10)->nullable();
            $table->json('emergency_contact')->default('{}');
            $table->json('health_flags')->default('{}');     // allergies, conditions, injuries
            $table->string('fitness_experience', 20)->default('beginner');
            $table->string('referral_code', 20)->unique()->nullable();
            $table->integer('loyalty_points')->default(0);
            $table->string('loyalty_tier', 20)->default('bronze');
            $table->uuid('enrolled_by_staff_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('trainer_id')->references('id')->on('trainers')->onDelete('set null');
            $table->foreign('enrolled_by_staff_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['gym_id', 'branch_id']);
            $table->index('trainer_id');
        });

        // ============================================================
        // Supporting tables
        // ============================================================
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->uuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('members');
        Schema::dropIfExists('trainers');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('scanner_devices');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('users');
        Schema::dropIfExists('gyms');
    }
};

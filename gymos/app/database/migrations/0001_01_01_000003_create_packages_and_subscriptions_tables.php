<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // Packages
        // ============================================================
        Schema::create('packages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gym_id');
            $table->json('name');                         // bilingual
            $table->json('description')->default('{}');   // bilingual
            $table->integer('duration_days');
            $table->decimal('price', 10, 2);
            $table->json('price_history')->default('[]'); // [{price, effective_from}]
            $table->boolean('includes_trainer')->default(false);
            $table->integer('class_credits_per_month')->nullable(); // null = unlimited
            $table->integer('max_freeze_days')->default(30);
            $table->integer('max_freeze_events')->default(2);
            $table->json('branch_ids')->default('[]');    // available at these branches
            $table->string('tier_badge', 20)->default('basic'); // basic, premium, elite, custom
            $table->json('feature_list')->default('[]');  // display features
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->index('gym_id');
        });

        // ============================================================
        // Promo Codes
        // ============================================================
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gym_id');
            $table->string('code', 20);
            $table->string('discount_type', 20); // PERCENTAGE, FIXED_AMOUNT
            $table->decimal('value', 10, 2);
            $table->decimal('min_purchase', 10, 2)->default(0);
            $table->integer('max_uses')->nullable();      // null = unlimited
            $table->integer('used_count')->default(0);
            $table->integer('per_user_limit')->default(1);
            $table->json('package_ids')->nullable();     // null = all packages
            $table->timestamp('valid_from');
            $table->timestamp('valid_until');
            $table->string('status', 20)->default('draft'); // draft, active, paused, exhausted, expired, revoked
            $table->uuid('created_by');
            $table->timestamps();

            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['gym_id', 'code']);
        });

        // ============================================================
        // Subscriptions
        // ============================================================
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gym_id');
            $table->uuid('branch_id');
            $table->uuid('member_id');
            $table->uuid('package_id');
            $table->uuid('enrolled_by_staff_id')->nullable();
            $table->uuid('promo_code_id')->nullable();
            $table->string('referral_code_used', 20)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->date('grace_until')->nullable();
            $table->string('status', 20)->default('pending'); // pending, active, expiring, frozen, grace, expired, cancelled
            $table->boolean('auto_renew')->default(false);
            $table->integer('class_credits_remaining')->nullable();
            $table->string('payment_reference')->nullable();
            $table->json('metadata')->default('{}');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('package_id')->references('id')->on('packages')->onDelete('cascade');
            $table->foreign('enrolled_by_staff_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('promo_code_id')->references('id')->on('promo_codes')->onDelete('set null');
            $table->index(['gym_id', 'member_id', 'status']);
            $table->index(['gym_id', 'end_date']);
        });

        // ============================================================
        // Freeze Events
        // ============================================================
        Schema::create('freeze_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('subscription_id');
            $table->uuid('requested_by');
            $table->uuid('approved_by')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_days');
            $table->string('reason');
            $table->string('status', 20)->default('pending'); // pending, active, completed, rejected
            $table->timestamps();

            $table->foreign('subscription_id')->references('id')->on('subscriptions')->onDelete('cascade');
            $table->foreign('requested_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        // ============================================================
        // QR Tokens
        // ============================================================
        Schema::create('qr_tokens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('member_id');
            $table->uuid('gym_id');
            $table->string('token_hash', 64);
            $table->json('branch_ids')->default('[]');
            $table->integer('token_version')->default(1);
            $table->timestamp('issued_at');
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->unique('token_hash');
        });

        // ============================================================
        // Check-In Logs (high-volume — will be partitioned in production)
        // ============================================================
        Schema::create('check_in_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gym_id');
            $table->uuid('branch_id');
            $table->uuid('member_id');
            $table->uuid('scanner_device_id')->nullable();
            $table->uuid('staff_id')->nullable();
            $table->string('method', 20); // qr, manual, staff_override, class
            $table->timestamp('checked_in_at');
            $table->timestamp('checked_out_at')->nullable();
            $table->integer('session_duration_min')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->json('metadata')->default('{}');

            $table->foreign('gym_id')->references('id')->on('gyms')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            $table->index(['gym_id', 'branch_id', 'checked_in_at']);
            $table->index(['member_id', 'checked_in_at']);
        });

        // ============================================================
        // Promo Code Usages
        // ============================================================
        Schema::create('promo_code_usages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('promo_code_id');
            $table->uuid('member_id');
            $table->uuid('subscription_id');
            $table->decimal('discount_applied', 10, 2);
            $table->timestamp('used_at');
            $table->uuid('staff_id')->nullable();

            $table->foreign('promo_code_id')->references('id')->on('promo_codes')->onDelete('cascade');
            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('subscription_id')->references('id')->on('subscriptions')->onDelete('cascade');
        });

        // ============================================================
        // Referral Events
        // ============================================================
        Schema::create('referral_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('referral_code', 20);
            $table->uuid('referrer_member_id');
            $table->uuid('referee_member_id');
            $table->timestamp('referee_enrolled_at');
            $table->timestamp('reward_issued_at')->nullable();
            $table->integer('referrer_points_awarded')->default(0);
            $table->decimal('referee_discount_applied', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('referrer_member_id')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('referee_member_id')->references('id')->on('members')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_events');
        Schema::dropIfExists('promo_code_usages');
        Schema::dropIfExists('check_in_logs');
        Schema::dropIfExists('qr_tokens');
        Schema::dropIfExists('freeze_events');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('packages');
    }
};

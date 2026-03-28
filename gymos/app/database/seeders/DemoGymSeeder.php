<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Gym;
use App\Models\Member;
use App\Models\Staff;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoGymSeeder extends Seeder
{
    public function run(): void
    {
        // ── Gym ──────────────────────────────────────────────────────
        $gym = Gym::create([
            'name' => ['en' => 'FitZone', 'ar' => 'فت زون'],
            'slug' => 'fitzone',
            'settings' => [
                'timezone' => 'Asia/Riyadh',
                'currency' => 'SAR',
                'default_locale' => 'ar',
                'qr_refresh_seconds' => 30,
                'grace_period_days' => 3,
                'loyalty' => [
                    'points_per_checkin' => 10,
                    'points_per_referral' => 100,
                ],
            ],
            'is_active' => true,
        ]);

        // ── Branches ─────────────────────────────────────────────────
        $mainBranch = Branch::withoutGlobalScopes()->create([
            'gym_id' => $gym->id,
            'name' => ['en' => 'Main Branch', 'ar' => 'الفرع الرئيسي'],
            'address' => [
                'line1' => ['en' => '123 King Fahd Road', 'ar' => 'طريق الملك فهد 123'],
                'city' => ['en' => 'Riyadh', 'ar' => 'الرياض'],
                'lat' => 24.7136,
                'lng' => 46.6753,
            ],
            'phone' => '+966501234567',
            'settings' => [
                'operating_hours' => [
                    'mon' => ['06:00', '23:00'],
                    'tue' => ['06:00', '23:00'],
                    'wed' => ['06:00', '23:00'],
                    'thu' => ['06:00', '23:00'],
                    'fri' => ['14:00', '23:00'],
                    'sat' => ['06:00', '23:00'],
                    'sun' => ['06:00', '23:00'],
                ],
                'capacity' => 200,
            ],
            'is_active' => true,
        ]);

        $secondBranch = Branch::withoutGlobalScopes()->create([
            'gym_id' => $gym->id,
            'name' => ['en' => 'North Branch', 'ar' => 'الفرع الشمالي'],
            'address' => [
                'line1' => ['en' => '45 Prince Sultan Street', 'ar' => 'شارع الأمير سلطان 45'],
                'city' => ['en' => 'Riyadh', 'ar' => 'الرياض'],
                'lat' => 24.7500,
                'lng' => 46.6500,
            ],
            'phone' => '+966507654321',
            'settings' => [
                'operating_hours' => [
                    'mon' => ['06:00', '23:00'],
                    'tue' => ['06:00', '23:00'],
                    'wed' => ['06:00', '23:00'],
                    'thu' => ['06:00', '23:00'],
                    'fri' => ['14:00', '23:00'],
                    'sat' => ['06:00', '23:00'],
                    'sun' => ['06:00', '23:00'],
                ],
                'capacity' => 150,
            ],
            'is_active' => true,
        ]);

        // ── Super Admin ──────────────────────────────────────────────
        $admin = User::create([
            'gym_id' => $gym->id,
            'type' => 'staff',
            'name' => ['en' => 'Admin User', 'ar' => 'المشرف العام'],
            'email' => 'admin@fitzone.com',
            'phone' => '+966500000001',
            'password' => 'password',
            'locale' => 'en',
            'is_active' => true,
        ]);
        $admin->assignRole('super-admin');

        // ── Branch Manager ───────────────────────────────────────────
        $manager = User::create([
            'gym_id' => $gym->id,
            'type' => 'staff',
            'name' => ['en' => 'Ahmad Manager', 'ar' => 'أحمد المدير'],
            'email' => 'manager@fitzone.com',
            'phone' => '+966500000002',
            'password' => 'password',
            'locale' => 'ar',
            'is_active' => true,
        ]);
        $manager->assignRole('branch-manager');

        Staff::withoutGlobalScopes()->create([
            'user_id' => $manager->id,
            'gym_id' => $gym->id,
            'branch_id' => $mainBranch->id,
            'employment_type' => 'full-time',
            'hire_date' => '2024-01-15',
            'status' => 'active',
        ]);

        $mainBranch->withoutGlobalScopes()->update(['manager_id' => $manager->id]);

        // ── Receptionist ─────────────────────────────────────────────
        $receptionist = User::create([
            'gym_id' => $gym->id,
            'type' => 'staff',
            'name' => ['en' => 'Sara Receptionist', 'ar' => 'سارة الاستقبال'],
            'email' => 'reception@fitzone.com',
            'phone' => '+966500000003',
            'password' => 'password',
            'locale' => 'ar',
            'is_active' => true,
        ]);
        $receptionist->assignRole('receptionist');

        Staff::withoutGlobalScopes()->create([
            'user_id' => $receptionist->id,
            'gym_id' => $gym->id,
            'branch_id' => $mainBranch->id,
            'employment_type' => 'full-time',
            'hire_date' => '2024-03-01',
            'status' => 'active',
        ]);

        // ── Trainer ──────────────────────────────────────────────────
        $trainerUser = User::create([
            'gym_id' => $gym->id,
            'type' => 'trainer',
            'name' => ['en' => 'Khalid Trainer', 'ar' => 'خالد المدرب'],
            'email' => 'trainer@fitzone.com',
            'phone' => '+966500000004',
            'password' => 'password',
            'locale' => 'ar',
            'is_active' => true,
        ]);
        $trainerUser->assignRole('personal-trainer');

        $trainer = Trainer::withoutGlobalScopes()->create([
            'user_id' => $trainerUser->id,
            'gym_id' => $gym->id,
            'branch_ids' => [$mainBranch->id, $secondBranch->id],
            'bio' => ['en' => 'Certified personal trainer with 5 years experience', 'ar' => 'مدرب شخصي معتمد مع 5 سنوات خبرة'],
            'certifications' => [
                ['name' => 'NASM CPT', 'issuer' => 'NASM', 'expiry_date' => '2027-06-01'],
            ],
            'specializations' => ['strength', 'weight-loss', 'functional-training'],
            'max_trainees' => 20,
            'availability' => [
                'sun' => ['08:00-12:00', '16:00-20:00'],
                'mon' => ['08:00-12:00', '16:00-20:00'],
                'tue' => ['08:00-12:00', '16:00-20:00'],
                'wed' => ['08:00-12:00', '16:00-20:00'],
                'thu' => ['08:00-12:00', '16:00-20:00'],
            ],
            'rating_avg' => 4.7,
        ]);

        // ── Member ───────────────────────────────────────────────────
        $memberUser = User::create([
            'gym_id' => $gym->id,
            'type' => 'member',
            'name' => ['en' => 'Mohammed Member', 'ar' => 'محمد العضو'],
            'email' => 'member@fitzone.com',
            'phone' => '+966500000005',
            'password' => 'password',
            'locale' => 'ar',
            'is_active' => true,
        ]);
        $memberUser->assignRole('trainee');

        Member::withoutGlobalScopes()->create([
            'user_id' => $memberUser->id,
            'gym_id' => $gym->id,
            'branch_id' => $mainBranch->id,
            'trainer_id' => $trainer->id,
            'dob' => '1995-08-15',
            'gender' => 'male',
            'emergency_contact' => [
                'name' => 'Ali Mohammed',
                'phone' => '+966500000099',
                'relationship' => 'brother',
            ],
            'health_flags' => [
                'allergies' => [],
                'conditions' => [],
                'injuries' => [],
            ],
            'fitness_experience' => 'intermediate',
            'referral_code' => strtoupper(Str::random(8)),
            'loyalty_points' => 150,
            'loyalty_tier' => 'bronze',
        ]);
    }
}

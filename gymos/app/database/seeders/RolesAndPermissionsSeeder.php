<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permissions ──────────────────────────────────────────────
        $permissions = [
            // Dashboard
            'dashboard.view',
            'dashboard.view-all-branches',

            // Check-in
            'checkin.validate',
            'checkin.manual',
            'checkin.view-logs',
            'checkin.override',

            // Staff
            'staff.view',
            'staff.create',
            'staff.edit',
            'staff.delete',
            'staff.manage-shifts',
            'staff.view-payroll',

            // Members
            'members.view',
            'members.create',
            'members.edit',
            'members.delete',
            'members.view-health',
            'members.import',
            'members.export',

            // Packages & Subscriptions
            'packages.view',
            'packages.create',
            'packages.edit',
            'packages.delete',
            'packages.manage-promos',
            'subscriptions.view',
            'subscriptions.create',
            'subscriptions.edit',
            'subscriptions.freeze',
            'subscriptions.cancel',
            'subscriptions.renew',

            // Trainers
            'trainers.view',
            'trainers.create',
            'trainers.edit',
            'trainers.delete',
            'trainers.assign-members',

            // Training plans (trainer-specific)
            'training-plans.view',
            'training-plans.create',
            'training-plans.edit',
            'training-plans.delete',

            // Classes
            'classes.view',
            'classes.create',
            'classes.edit',
            'classes.delete',
            'classes.book',
            'classes.cancel-booking',

            // Inventory & POS
            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            'inventory.pos',
            'inventory.purchase-orders',

            // CRM
            'crm.view',
            'crm.create-lead',
            'crm.edit-lead',
            'crm.delete-lead',
            'crm.manage-pipeline',

            // Loyalty
            'loyalty.view',
            'loyalty.manage-rewards',
            'loyalty.adjust-points',
            'loyalty.manage-challenges',

            // Waivers
            'waivers.view',
            'waivers.create-template',
            'waivers.edit-template',
            'waivers.sign',

            // Notifications
            'notifications.view',
            'notifications.broadcast',
            'notifications.manage-templates',

            // Goals & Challenges
            'goals.view',
            'goals.create',
            'goals.edit',

            // Reports
            'reports.view',
            'reports.export',
            'reports.view-financial',

            // Settings
            'settings.gym',
            'settings.branches',
            'settings.roles',
            'settings.devices',
            'settings.audit-logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ── Roles ────────────────────────────────────────────────────

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $branchManager = Role::firstOrCreate(['name' => 'branch-manager', 'guard_name' => 'web']);
        $branchManager->syncPermissions([
            'dashboard.view',
            'checkin.validate', 'checkin.manual', 'checkin.view-logs', 'checkin.override',
            'staff.view', 'staff.create', 'staff.edit', 'staff.manage-shifts', 'staff.view-payroll',
            'members.view', 'members.create', 'members.edit', 'members.view-health', 'members.export',
            'packages.view', 'packages.manage-promos',
            'subscriptions.view', 'subscriptions.create', 'subscriptions.edit', 'subscriptions.freeze', 'subscriptions.cancel', 'subscriptions.renew',
            'trainers.view', 'trainers.assign-members',
            'classes.view', 'classes.create', 'classes.edit', 'classes.delete',
            'inventory.view', 'inventory.create', 'inventory.edit', 'inventory.pos', 'inventory.purchase-orders',
            'crm.view', 'crm.create-lead', 'crm.edit-lead', 'crm.manage-pipeline',
            'loyalty.view', 'loyalty.manage-rewards', 'loyalty.adjust-points', 'loyalty.manage-challenges',
            'waivers.view', 'waivers.create-template', 'waivers.edit-template',
            'notifications.view', 'notifications.broadcast',
            'goals.view', 'goals.create', 'goals.edit',
            'reports.view', 'reports.export', 'reports.view-financial',
            'settings.branches',
        ]);

        $receptionist = Role::firstOrCreate(['name' => 'receptionist', 'guard_name' => 'web']);
        $receptionist->syncPermissions([
            'dashboard.view',
            'checkin.validate', 'checkin.manual', 'checkin.view-logs',
            'members.view', 'members.create', 'members.edit',
            'packages.view',
            'subscriptions.view', 'subscriptions.create', 'subscriptions.renew',
            'classes.view', 'classes.book', 'classes.cancel-booking',
            'inventory.view', 'inventory.pos',
            'crm.view', 'crm.create-lead', 'crm.edit-lead',
            'waivers.view', 'waivers.sign',
            'notifications.view',
        ]);

        $personalTrainer = Role::firstOrCreate(['name' => 'personal-trainer', 'guard_name' => 'web']);
        $personalTrainer->syncPermissions([
            'dashboard.view',
            'members.view', 'members.view-health',
            'training-plans.view', 'training-plans.create', 'training-plans.edit', 'training-plans.delete',
            'classes.view', 'classes.create', 'classes.edit',
            'goals.view', 'goals.create', 'goals.edit',
            'notifications.view',
        ]);

        $trainee = Role::firstOrCreate(['name' => 'trainee', 'guard_name' => 'web']);
        $trainee->syncPermissions([
            'dashboard.view',
            'training-plans.view',
            'classes.view', 'classes.book', 'classes.cancel-booking',
            'loyalty.view',
            'waivers.sign',
            'goals.view',
            'notifications.view',
        ]);

        $gateScanner = Role::firstOrCreate(['name' => 'gate-scanner', 'guard_name' => 'web']);
        $gateScanner->syncPermissions([
            'checkin.validate',
        ]);

        $itAdmin = Role::firstOrCreate(['name' => 'it-admin', 'guard_name' => 'web']);
        $itAdmin->syncPermissions([
            'dashboard.view',
            'settings.gym', 'settings.branches', 'settings.roles', 'settings.devices', 'settings.audit-logs',
            'notifications.manage-templates',
        ]);
    }
}

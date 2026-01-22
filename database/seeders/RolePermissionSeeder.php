<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles & permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // === PERMISSIONS ===
        $permissions = [
            // Master Data
            'manage fields',
            'manage job positions',

            // Hiring
            'view applications',
            'update application status',
            'finalize application',

            // Learning
            'manage modules',
            'view learning progress',

            // Exam & Evaluation
            'manage exams',
            'grade exams',
            'conduct interview',

            // Candidate
            'apply job',
            'access learning',
            'take exam',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // === ROLES ===
        $roles = [
            'super_admin',
            'hr_admin',
            'assessor',
            'trainer',
            'candidate',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // === ROLE → PERMISSION MAPPING ===

        Role::findByName('super_admin')->syncPermissions(Permission::all());

        Role::findByName('hr_admin')->syncPermissions([
            'manage fields',
            'manage job positions',
            'view applications',
            'update application status',
            'finalize application',
        ]);

        Role::findByName('assessor')->syncPermissions([
            'view applications',
            'grade exams',
            'conduct interview',
        ]);

        Role::findByName('trainer')->syncPermissions([
            'manage modules',
            'view learning progress',
        ]);

        Role::findByName('candidate')->syncPermissions([
            'apply job',
            'access learning',
            'take exam',
        ]);
    }
}

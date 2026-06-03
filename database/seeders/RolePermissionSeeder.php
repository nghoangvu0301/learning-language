<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        // 🔥 SỬA: Đồng bộ với middleware trong routes
        $permissions = [
            // Vocabulary
            'view vocabulary', 'create vocabulary', 'edit vocabulary', 'delete vocabulary',
            // Exercise
            'do exercise', 'view exercise history', 'clear exercise history',
            // Dictionary
            'lookup dictionary',
            // Listening
            'view listening', 'create listening', 'edit listening', 'delete listening',
            // Writing
            'do writing',
            // Admin
            'manage users', 'manage courses', 'view admin dashboard',
            'manage content', 'view analytics', 'manage settings',
        ];
        
        // Tạo permissions cho cả 2 guards
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'api']);
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }
        
        // Roles cho cả 2 guards
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'api']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'api']);
        
        $adminRoleWeb = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $studentRoleWeb = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $teacherRoleWeb = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        
        // Gán permissions cho Admin (tất cả)
        $adminRole->givePermissionTo(Permission::where('guard_name', 'api')->get());
        $adminRoleWeb->givePermissionTo(Permission::where('guard_name', 'web')->get());
        
        // Student permissions
        $studentPermissions = [
            'view vocabulary', 'create vocabulary', 'edit vocabulary', 'delete vocabulary',
            'do exercise', 'view exercise history',
            'view listening', 'create listening', 'edit listening', 'delete listening',
            'lookup dictionary',
            'do writing',
        ];
        
        $studentRole->givePermissionTo($studentPermissions);
        $studentRoleWeb->givePermissionTo($studentPermissions);
        
        // Teacher permissions (thêm manage courses)
        $teacherRole->givePermissionTo(array_merge($studentPermissions, ['manage courses']));
        $teacherRoleWeb->givePermissionTo(array_merge($studentPermissions, ['manage courses']));
        
        // Tạo users
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $adminUser->assignRole('admin');
        
        $studentUser = User::firstOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Student',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $studentUser->assignRole('student');
        
        $teacherUser = User::firstOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Teacher',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $teacherUser->assignRole('teacher');
        
        $this->command->info('✅ Roles và permissions đã được tạo thành công!');
    }
}
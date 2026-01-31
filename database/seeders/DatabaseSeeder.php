<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = [
        'documents-view',
        'documents-create',
        'documents-update',
        'documents-delete'
    ];
    
        $roles = [
        'admin',
        'manager',
        'employee'
    ];

    foreach ($permissions as $permission) {
        Permission::firstOrCreate([
            'name' => $permission,
            'guard_name' => 'web'
        ]);
    }

    foreach ($roles as $role) {
        Role::firstOrCreate([
            'name' => $role
        ]);
    }


    // assigning permission to Admin
    $adminRole = Role::where('name', 'admin')->first();
    $adminRole->givePermissionTo(Permission::all()); 

    // assigning permission to Manager
    $managerRole = Role::where('name', 'manager')->first();
    $managerRole->givePermissionTo([
        'documents-view', 'documents-create', 'documents-update'
    ]);

    // assigning permission to Employee
    $employeeRole = Role::where('name', 'employee')->first();
    $employeeRole->givePermissionTo([
        'documents-view'
    ]);



    // create admin user
    $admin = User::factory()->state([
        'name' => 'Admin',
        'email' => 'admin@mail.com'
    ])
        ->hasDocuments()
        ->create();

    $admin->assignRole('admin');

    // create manager user
    $manager = User::factory()->state([
        'name' => 'Manager',
        'email' => 'manager@mail.com'
    ])
        ->hasDocuments()
        ->create();

    $manager->assignRole('manager');

    // create employee user
    $employee = User::factory()->state([
        'name' => 'Employee',
        'email' => 'employee@mail.com'
    ])
        ->hasDocuments()
        ->create();

    $employee->assignRole('employee');

    }
}

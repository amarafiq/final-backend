<?php

namespace Database\Seeders;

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
        'documents-delete',
        'documents-download',
        'categories-view',
        'departments-view'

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
            'name' => $role,
            'guard_name' => 'web'
        ]);
    }


    // assigning permission to Admin
    $adminRole = Role::where('name', 'admin')->first();
    $adminRole->givePermissionTo(Permission::all()); 

    // assigning permission to Manager
    $managerRole = Role::where('name', 'manager')->first();
    $managerRole->givePermissionTo([
        'documents-view', 
        'documents-create',
        'documents-update', 
        'documents-download', 
        'departments-view', 
        'categories-view'
    ]); 

    // assigning permission to Employee
    $employeeRole = Role::where('name', 'employee')->first();
    $employeeRole->givePermissionTo([
        'documents-view', 
        'documents-download',
        'departments-view', 
        'categories-view'
    ]);

        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            DocumentSeeder::class,
        ]);
    }
}

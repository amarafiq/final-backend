<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
     {
        // Departments
        $department_names = ['Human Resource', 'Finance', 'Information Technology', 'Marketing', 'Operations'];
        $departments = [];
        foreach ($department_names as $name) {
            $departments[] = Department::create(['name' => $name]);
        }
        $faker = Faker::create();

        // Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => null,
        ]);

        $admin->assignRole('admin');

        // Managers
        $managerDepartments = array_slice($departments, 0, 4);
        foreach ($managerDepartments as $department) {
            $manager = User::create([
                'name' => $faker->name(),
                'email' => $faker->email(),
                'password' => Hash::make('password'),
                'role' => 'manager',
                'department_id' => $department->id,
            ]);

            $manager->assignRole('manager');
        }

        // Employees
        $employeeDepartments = [
            $departments[0]->id => 2,
            $departments[1]->id => 2, 
            $departments[2]->id => 1, 
            $departments[3]->id => 1, 
            $departments[4]->id => 1, 
        ];

        $employeeCount = 1;
        foreach ($employeeDepartments as $department_id => $count) {
            for ($i = 0; $i < $count; $i++) {
                $employee = User::create([
                    'name' => $faker->name(),
                    'email' => $faker->email(),
                    'password' => Hash::make('password'),
                    'role' => 'employee',
                    'department_id' => $department_id,
                ]);

                $employee->assignRole('employee');

                $employeeCount++;
            }
        }
    }
}

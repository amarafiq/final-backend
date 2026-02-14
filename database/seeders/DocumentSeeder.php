<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Pest\Support\Str;

class DocumentSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
     {
        $users = User::all();
        $categories = Category::all()->pluck('id')->toArray();
        $departments = Department::all();
        $faker = Faker::create();
      

        $titles = [
            'Employee Handbook',
            'Q4 Financial Report', 
            'Network Security Policy',
            'Marketing Campaign Plan', 
            'Operations Workflow Guide', 
            'Onboarding Checklist',
            'Budget Forecast 2026', 
            'Software Installation Manual', 
            'Brand Guidelines',
            'Incident Response Protocol', 
            'Sales Performance Report', 
            'Leave Policy',
            'Server Maintenance Log', 
            'Social Media Calendar', 
            'Procurement Process',
            'Annual Compliance Report', 
            'Remote Work Policy', 
            'Project Timeline Template',
            'Expense Reimbursement Form', 
            'Data Backup Procedure', 
            'Customer Feedback Summary',
            'Training Module - Cybersecurity', 
            'Vendor Agreement Draft', 
            'Performance Review Form',
            'Disaster Recovery Plan', 
            'Product Launch Strategy', 
            'IT Asset Inventory',
            'Diversity & Inclusion Report', 
            'Travel Request Form', 
            'Code of Conduct'
        ];

        $descriptions = [
            'Comprehensive guide for new employees.',
            'Detailed financial analysis for Q4 2025.',
            'Mandatory security protocols for all staff.',
            'Strategy for upcoming product marketing.',
            'Step-by-step operational procedures.',
            'Checklist for HR onboarding process.',
            'Projected budget allocations for FY2026.',
            'Instructions for installing company software.',
            'Official brand usage and design rules.',
            'Steps to follow during security incidents.',
            'Monthly sales metrics and insights.',
            'Rules regarding vacation and sick leave.',
            'Log of scheduled server maintenance.',
            'Planned social media posts for Q1.',
            'Guidelines for purchasing approvals.',
            'Regulatory compliance documentation.',
            'Policies for remote/hybrid work.',
            'Template for project scheduling.',
            'Form for employee expense claims.',
            'Procedure to backup critical data.',
            'Summary of customer survey results.',
            'Mandatory cybersecurity training material.',
            'Draft contract for vendor services.',
            'Form used in annual reviews.',
            'Plan for business continuity during disasters.',
            'Go-to-market strategy for new product.',
            'Inventory of all IT hardware assets.',
            'Report on workplace diversity metrics.',
            'Form to request business travel.',
            'Ethical guidelines for all employees.'
        ];

        $access_level = ['public', 'department', 'private'];

        for ($i = 0; $i < 30; $i++) {
            if ($i < 15) {
                $access_level = 'public'; 
            } elseif ($i < 24) {
                $access_level = 'department'; 
            } else {
                $access_level = 'private';
            }

            // Pick random uploader (exclude admin for realism, but allowed)
            $uploader = $users->whereIn('role', ['admin', 'manager'])->random();
            $department_id = $uploader->department_id ?? $departments->random()->id;

            // Assign category
            $category_id = $categories[array_rand($categories)];

            // Generate file details
            $file_type = $faker->randomElement(['pdf', 'docx', 'xlsx', 'jpg', 'png']);
            $file_name = $faker->word . '_' . Str::random(8);
            $file_path = "storage/documents/{$file_name}.{$file_type}";
            $file_size = random_int(1024, 10485760);

            Document::create([
                'title' => $titles[$i],
                'description' => $descriptions[$i],
                'file_name' => $file_name,
                'file_path' => $file_path,
                'file_type' => $file_type,
                'file_size' => $file_size,
                'category_id' => $category_id,
                'department_id' => $department_id,
                'uploaded_by' => $uploader->id,
                'access_level' => $access_level,
                'download_count' => rand(0, 100),
            ]);
        }
    }
}
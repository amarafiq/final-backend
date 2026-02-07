<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'title'       => 'Policy',
                'description' => 'Official company policies',
            ],
            [
                'title'       => 'Report',
                'description' => 'Performance or financial reports',
            ],
            [
                'title'       => 'Template',
                'description' => 'Reusable document templates',
            ],
            [
                'title'       => 'Guide',
                'description' => 'How-to guides and manuals',
            ],
            [
                'title'       => 'Form',
                'description' => 'Standard forms for internal use',
            ],
            [
                'title'       => 'Other',
                'description' => 'Miscellaneous documents',
            ],
        
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
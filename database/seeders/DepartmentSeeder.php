<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'HR department handling employee matters, benefits, and policies',
                'is_active' => true,
            ],
            [
                'name' => 'Information Technology',
                'description' => 'IT department managing systems, software, and technical support',
                'is_active' => true,
            ],
            [
                'name' => 'Safety & Security',
                'description' => 'Safety department ensuring workplace safety and security protocols',
                'is_active' => true,
            ],
            [
                'name' => 'Production',
                'description' => 'Production department overseeing manufacturing processes',
                'is_active' => true,
            ],
            [
                'name' => 'Quality Assurance',
                'description' => 'QA department ensuring product quality and standards',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}

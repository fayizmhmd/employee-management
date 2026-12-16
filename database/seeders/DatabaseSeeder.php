<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrator', 'password' => 'password'],
        );

        $departments = collect([
            'Human Resources' => 'Recruitment, onboarding and employee relations.',
            'Engineering' => 'Builds and maintains the company\'s software products.',
            'Finance' => 'Accounting, payroll and financial planning.',
            'Marketing' => 'Brand, campaigns and market research.',
            'Sales' => 'Customer acquisition and account management.',
            'Operations' => null,
        ])->map(fn ($description, $name) => Department::firstOrCreate(
            ['name' => $name],
            ['description' => $description],
        ));

        // Leave "Operations" empty so the delete-protection can be seen in action on other departments.
        if (Employee::count() === 0) {
            $departments->except('Operations')->each(
                fn (Department $d) => Employee::factory()->count(5)->for($d)->create()
            );
        }
    }
}

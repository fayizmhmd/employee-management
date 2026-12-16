<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(array_keys(Employee::GENDERS));

        return [
            'full_name' => fake()->name($gender === 'other' ? null : $gender),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('+1 ###-###-####'),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-19 years')->format('Y-m-d'),
            'gender' => $gender,
            'address' => fake()->address(),
            'profile_photo' => null,
            'department_id' => Department::factory(),
        ];
    }
}

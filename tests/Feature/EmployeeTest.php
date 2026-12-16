<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->department = Department::factory()->create(['name' => 'Engineering']);
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '+1 555-123-4567',
            'date_of_birth' => now()->subYears(30)->subDays(10)->toDateString(),
            'gender' => 'female',
            'address' => "12 Main Street\nSpringfield",
            'department_id' => $this->department->id,
        ], $overrides);
    }

    public function test_create_form_shows_departments_from_database(): void
    {
        Department::factory()->create(['name' => 'Marketing']);

        $this->get('/employees/create')->assertOk()
            ->assertSee('<option value="'.$this->department->id.'"', false)
            ->assertSee('Engineering')->assertSee('Marketing');
    }

    public function test_create_redirects_to_department_form_when_none_exist(): void
    {
        $this->department->delete();

        $this->get('/employees/create')->assertRedirect('/departments/create')->assertSessionHas('error');
    }

    public function test_employee_can_be_created_with_photo(): void
    {
        $photo = UploadedFile::fake()->image('me.jpg', 300, 300);

        $response = $this->post('/employees', $this->validData(['profile_photo' => $photo]));

        $employee = Employee::sole();
        $response->assertRedirect("/employees/{$employee->id}")->assertSessionHas('success');
        $this->assertSame('jane@example.com', $employee->email);
        $this->assertNotNull($employee->profile_photo);
        Storage::disk('public')->assertExists($employee->profile_photo);
    }

    public function test_employee_can_be_created_without_photo(): void
    {
        $this->post('/employees', $this->validData())->assertSessionHasNoErrors();
        $this->assertNull(Employee::sole()->profile_photo);
    }

    public function test_validation_rules(): void
    {
        Employee::factory()->for($this->department)->create(['email' => 'taken@example.com']);

        $cases = [
            'full_name' => ['full_name' => ''],
            'email' => ['email' => 'not-an-email'],
            'phone' => ['phone' => 'abc'],
            'date_of_birth' => ['date_of_birth' => now()->addDay()->toDateString()],
            'gender' => ['gender' => 'robot'],
            'address' => ['address' => ''],
            'department_id' => ['department_id' => 9999],
            'profile_photo' => ['profile_photo' => UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')],
        ];

        foreach ($cases as $field => $override) {
            $this->post('/employees', $this->validData($override))->assertSessionHasErrors($field);
        }

        $this->post('/employees', $this->validData(['email' => 'TAKEN@example.com']))->assertSessionHasErrors('email');
        $this->post('/employees', $this->validData(['profile_photo' => UploadedFile::fake()->image('big.jpg')->size(3000)]))
            ->assertSessionHasErrors('profile_photo');

        $this->assertSame(1, Employee::count());
    }

    public function test_employee_details_page(): void
    {
        $employee = Employee::factory()->for($this->department)->create([
            'date_of_birth' => now()->subYears(42)->toDateString(),
        ]);

        $this->get("/employees/{$employee->id}")->assertOk()
            ->assertSee($employee->full_name)
            ->assertSee($employee->email)
            ->assertSee('42 years')
            ->assertSee('Engineering');
    }

    public function test_employee_can_be_updated_and_photo_replaced(): void
    {
        $old = UploadedFile::fake()->image('old.jpg')->store('employees', 'public');
        $employee = Employee::factory()->for($this->department)->create(['profile_photo' => $old, 'email' => 'a@example.com']);
        $other = Department::factory()->create();

        $this->get("/employees/{$employee->id}/edit")->assertOk()->assertSee('a@example.com');

        $this->put("/employees/{$employee->id}", $this->validData([
            'email' => 'a@example.com', // own email must not fail uniqueness
            'full_name' => 'Renamed Person',
            'department_id' => $other->id,
            'profile_photo' => UploadedFile::fake()->image('new.png'),
        ]))->assertSessionHasNoErrors()->assertRedirect("/employees/{$employee->id}");

        $employee->refresh();
        $this->assertSame('Renamed Person', $employee->full_name);
        $this->assertSame($other->id, $employee->department_id);
        $this->assertNotSame($old, $employee->profile_photo);
        Storage::disk('public')->assertExists($employee->profile_photo);
        Storage::disk('public')->assertMissing($old);
    }

    public function test_update_without_new_photo_keeps_existing_photo(): void
    {
        $old = UploadedFile::fake()->image('old.jpg')->store('employees', 'public');
        $employee = Employee::factory()->for($this->department)->create(['profile_photo' => $old]);

        $this->put("/employees/{$employee->id}", $this->validData())->assertSessionHasNoErrors();

        $this->assertSame($old, $employee->fresh()->profile_photo);
        Storage::disk('public')->assertExists($old);
    }

    public function test_photo_can_be_removed(): void
    {
        $old = UploadedFile::fake()->image('old.jpg')->store('employees', 'public');
        $employee = Employee::factory()->for($this->department)->create(['profile_photo' => $old]);

        $this->put("/employees/{$employee->id}", $this->validData(['remove_photo' => '1']))->assertSessionHasNoErrors();

        $this->assertNull($employee->fresh()->profile_photo);
        Storage::disk('public')->assertMissing($old);
    }

    public function test_employee_can_be_deleted_along_with_photo(): void
    {
        $photo = UploadedFile::fake()->image('p.jpg')->store('employees', 'public');
        $employee = Employee::factory()->for($this->department)->create(['profile_photo' => $photo]);

        $this->delete("/employees/{$employee->id}")->assertRedirect('/employees')->assertSessionHas('success');

        $this->assertModelMissing($employee);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_listing_shows_columns_and_total(): void
    {
        $employee = Employee::factory()->for($this->department)->create([
            'date_of_birth' => now()->subYears(25)->toDateString(),
        ]);

        $this->get('/employees')->assertOk()
            ->assertSee($employee->full_name)
            ->assertSee($employee->phone)
            ->assertSee($employee->date_of_birth->format('d M Y'))
            ->assertSee('Engineering')
            ->assertSee('1 employee')
            ->assertSee('data-label="Age">25<', false);
    }

    public function test_listing_empty_states(): void
    {
        $this->get('/employees')->assertOk()->assertSee('No employees yet');
        $this->get('/employees?search=zzz')->assertOk()->assertSee('No employees match your search');
    }

    public function test_search_by_name_email_and_phone(): void
    {
        Employee::factory()->for($this->department)->create(['full_name' => 'Alice Wonder', 'email' => 'alice@corp.test', 'phone' => '111-0000']);
        Employee::factory()->for($this->department)->create(['full_name' => 'Bob Builder', 'email' => 'bob@corp.test', 'phone' => '222-9999']);

        $this->get('/employees?search=alice')->assertSee('Alice Wonder')->assertDontSee('Bob Builder');
        $this->get('/employees?search=bob@corp')->assertSee('Bob Builder')->assertDontSee('Alice Wonder');
        $this->get('/employees?search=222-99')->assertSee('Bob Builder')->assertDontSee('Alice Wonder');
        // LIKE wildcards in user input are treated literally.
        $this->get('/employees?search=%25')->assertSee('No employees match your search');
        Employee::factory()->for($this->department)->create(['full_name' => 'Under Score', 'email' => 'a_b@corp.test']);
        Employee::factory()->for($this->department)->create(['full_name' => 'No Score', 'email' => 'axb@corp.test']);
        $this->get('/employees?search=a_b')->assertSee('Under Score')->assertDontSee('No Score');
    }

    public function test_filter_by_department(): void
    {
        $sales = Department::factory()->create(['name' => 'Sales']);
        Employee::factory()->for($this->department)->create(['full_name' => 'Eng Person']);
        Employee::factory()->for($sales)->create(['full_name' => 'Sales Person']);

        $this->get("/employees?department={$sales->id}")->assertSee('Sales Person')->assertDontSee('Eng Person');
        $this->get("/employees?department={$sales->id}&search=Eng")->assertSee('No employees match your search');
    }

    public function test_listing_is_paginated_server_side_and_keeps_filters(): void
    {
        Employee::factory()->count(25)->for($this->department)->create();

        $page1 = $this->get('/employees?department='.$this->department->id);
        $page1->assertOk();
        $this->assertCount(10, $page1->viewData('employees')->items());
        $this->assertSame(25, $page1->viewData('employees')->total());
        $page1->assertSee('department='.$this->department->id.'&amp;page=2', false);

        $page3 = $this->get('/employees?page=3');
        $this->assertCount(5, $page3->viewData('employees')->items());
    }

    public function test_age_is_calculated_from_date_of_birth(): void
    {
        $employee = Employee::factory()->make(['date_of_birth' => now()->subYears(30)->addDay()->toDateString()]);
        $this->assertSame(29, $employee->age);
    }

    public function test_photo_url_is_host_relative(): void
    {
        $employee = Employee::factory()->make(['profile_photo' => 'employees/x.png']);
        $this->assertSame('/storage/employees/x.png', $employee->photo_url);
    }
}

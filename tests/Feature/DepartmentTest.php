<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_lists_departments_with_employee_counts(): void
    {
        $dept = Department::factory()->create(['name' => 'Engineering']);
        Employee::factory()->count(3)->for($dept)->create();

        $this->get('/departments')->assertOk()->assertSee('Engineering')->assertSee('1 department');
    }

    public function test_index_shows_empty_state(): void
    {
        $this->get('/departments')->assertOk()->assertSee('No departments yet');
    }

    public function test_department_can_be_created(): void
    {
        $this->get('/departments/create')->assertOk();

        $this->post('/departments', ['name' => '  Finance ', 'description' => 'Money things'])
            ->assertRedirect('/departments')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('departments', ['name' => 'Finance', 'description' => 'Money things']);
    }

    public function test_description_is_optional(): void
    {
        $this->post('/departments', ['name' => 'Legal'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('departments', ['name' => 'Legal', 'description' => null]);
    }

    public function test_name_is_required_and_unique(): void
    {
        Department::factory()->create(['name' => 'Sales']);

        $this->post('/departments', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/departments', ['name' => 'Sales'])->assertSessionHasErrors('name');
        $this->assertSame(1, Department::count());
    }

    public function test_department_can_be_viewed(): void
    {
        $dept = Department::factory()->create();
        $emp = Employee::factory()->for($dept)->create();

        $this->get("/departments/{$dept->id}")->assertOk()->assertSee($dept->name)->assertSee($emp->full_name);
    }

    public function test_department_can_be_updated_and_keeps_its_own_name(): void
    {
        $dept = Department::factory()->create(['name' => 'Ops']);

        $this->get("/departments/{$dept->id}/edit")->assertOk()->assertSee('Ops');

        // Saving with the same name must not trip the unique rule.
        $this->put("/departments/{$dept->id}", ['name' => 'Ops', 'description' => 'Updated'])
            ->assertSessionHasNoErrors()->assertRedirect('/departments');

        $this->assertSame('Updated', $dept->fresh()->description);
    }

    public function test_empty_department_can_be_deleted(): void
    {
        $dept = Department::factory()->create();

        $this->delete("/departments/{$dept->id}")->assertRedirect('/departments')->assertSessionHas('success');
        $this->assertModelMissing($dept);
    }

    public function test_department_with_employees_cannot_be_deleted(): void
    {
        $dept = Department::factory()->create(['name' => 'Busy']);
        Employee::factory()->for($dept)->create();

        $this->from('/departments')->delete("/departments/{$dept->id}")
            ->assertRedirect('/departments')
            ->assertSessionHas('error');

        $this->assertModelExists($dept);
    }

    public function test_database_foreign_key_also_blocks_deletion(): void
    {
        $dept = Department::factory()->create();
        Employee::factory()->for($dept)->create();

        $this->expectException(QueryException::class);
        $dept->delete();
    }

    public function test_missing_department_returns_404(): void
    {
        $this->get('/departments/999')->assertNotFound();
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $departments = Department::withCount('employees')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', [
            'departments' => $departments,
            'search' => $search,
            'totalDepartments' => Department::count(),
        ]);
    }

    public function create(): View
    {
        return view('departments.create', ['department' => new Department]);
    }

    public function store(DepartmentRequest $request): RedirectResponse
    {
        $department = Department::create($request->validated());

        return redirect()->route('departments.index')
            ->with('success', "Department \"{$department->name}\" was created.");
    }

    public function show(Department $department): View
    {
        $department->loadCount('employees');

        return view('departments.show', [
            'department' => $department,
            'employees' => $department->employees()->orderBy('full_name')->paginate(10),
        ]);
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', compact('department'));
    }

    public function update(DepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return redirect()->route('departments.index')
            ->with('success', "Department \"{$department->name}\" was updated.");
    }

    public function destroy(Department $department): RedirectResponse
    {
        if ($count = $department->employees()->count()) {
            return back()->with('error', "\"{$department->name}\" cannot be deleted because {$count} "
                .str('employee')->plural($count).' '.($count === 1 ? 'is' : 'are').' assigned to it. Reassign or remove them first.');
        }

        try {
            $department->delete();
        } catch (QueryException $e) {
            // The foreign key (restrictOnDelete) is the last line of defence if an employee was added concurrently.
            report($e);

            return back()->with('error', "\"{$department->name}\" could not be deleted because it is still in use.");
        }

        return redirect()->route('departments.index')
            ->with('success', "Department \"{$department->name}\" was deleted.");
    }
}

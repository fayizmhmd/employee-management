<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $departmentId = $request->integer('department') ?: null;

        $employees = Employee::with('department')
            ->search($search)
            ->inDepartment($departmentId)
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => $this->departmentOptions(),
            'search' => $search,
            'departmentId' => $departmentId,
            'totalEmployees' => Employee::count(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $departments = $this->departmentOptions();

        if ($departments->isEmpty()) {
            return redirect()->route('departments.create')
                ->with('error', 'Create at least one department before adding employees.');
        }

        return view('employees.create', [
            'employee' => new Employee,
            'departments' => $departments,
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo', 'remove_photo']);
        $newPhoto = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $newPhoto = $data['profile_photo'] = $this->storePhoto($request->file('profile_photo'));
            }

            $employee = Employee::create($data);
        } catch (Throwable $e) {
            $this->discardPhoto($newPhoto);
            report($e);

            return back()->withInput()->with('error', 'The employee could not be saved. Please try again.');
        }

        return redirect()->route('employees.show', $employee)
            ->with('success', "{$employee->full_name} was added successfully.");
    }

    public function show(Employee $employee): View
    {
        $employee->load('department');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departments' => $this->departmentOptions(),
        ]);
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo', 'remove_photo']);
        $oldPhoto = $employee->profile_photo;
        $newPhoto = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $newPhoto = $data['profile_photo'] = $this->storePhoto($request->file('profile_photo'));
            } elseif ($request->boolean('remove_photo')) {
                $data['profile_photo'] = null;
            }

            DB::transaction(fn () => $employee->update($data));
        } catch (Throwable $e) {
            $this->discardPhoto($newPhoto);
            report($e);

            return back()->withInput()->with('error', 'The employee could not be updated. Please try again.');
        }

        // Only remove the old file once the database points at the new value.
        if ($oldPhoto && $oldPhoto !== $employee->profile_photo) {
            $this->discardPhoto($oldPhoto);
        }

        return redirect()->route('employees.show', $employee)
            ->with('success', "{$employee->full_name} was updated successfully.");
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $name = $employee->full_name;

        try {
            $employee->delete();
            $employee->deletePhoto();
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', "{$name} could not be deleted. Please try again.");
        }

        return redirect()->route('employees.index')->with('success', "{$name} was deleted.");
    }

    private function departmentOptions()
    {
        return Department::orderBy('name')->pluck('name', 'id');
    }

    private function storePhoto(UploadedFile $file): string
    {
        $path = $file->store(Employee::PHOTO_DIR, Employee::PHOTO_DISK);

        if ($path === false) {
            throw new \RuntimeException('Failed to store the uploaded profile photo.');
        }

        return $path;
    }

    private function discardPhoto(?string $path): void
    {
        if ($path) {
            Storage::disk(Employee::PHOTO_DISK)->delete($path);
        }
    }
}

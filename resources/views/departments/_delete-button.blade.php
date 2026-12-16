{{-- Departments with employees can't be deleted: the button is disabled with an explanation (the server enforces it too). --}}
@php($inUse = $department->employees_count > 0)
@if ($inUse)
    <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip"
          data-bs-title="Has {{ $department->employees_count }} {{ \Illuminate\Support\Str::plural('employee', $department->employees_count) }} — reassign them before deleting">
        <button type="button" class="btn btn-sm {{ $compact ? 'btn-link' : 'btn-outline-danger' }} text-danger" disabled aria-label="Delete {{ $department->name }} (unavailable)">
            @if ($compact) Delete @else <i class="bi bi-trash3"></i><span class="d-none d-sm-inline"> Delete</span> @endif
        </button>
    </span>
@else
    <button type="button" class="btn btn-sm {{ $compact ? 'btn-link' : 'btn-outline-danger' }} text-danger" aria-label="Delete {{ $department->name }}"
            data-delete-url="{{ route('departments.destroy', $department) }}"
            data-delete-name="{{ $department->name }}"
            data-delete-message="This department will be permanently removed.">
        @if ($compact) Delete @else <i class="bi bi-trash3"></i><span class="d-none d-sm-inline"> Delete</span> @endif
    </button>
@endif

<form method="POST" action="{{ $action }}" novalidate data-once>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="card" style="max-width: 720px">
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Department name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" maxlength="100" required autofocus
                       value="{{ old('name', $department->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="description" class="form-label">Description <span class="text-secondary small">(optional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="1000"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $department->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
            <a href="{{ route('departments.index') }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i> {{ $department->exists ? 'Save changes' : 'Add department' }}</button>
        </div>
    </div>
</form>

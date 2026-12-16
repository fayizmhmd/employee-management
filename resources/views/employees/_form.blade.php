{{-- Shared by create and edit. Expects $employee, $departments, $action, $method. --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate data-once>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="row g-3">
        <div class="col-lg-4 order-lg-2">
            <div class="card h-100">
                <div class="card-header py-3"><h2 class="h6 mb-0">Profile photo</h2></div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <img id="photoPreview" src="{{ $employee->photo_url }}" alt="Profile photo preview"
                             class="avatar avatar-lg object-fit-cover {{ $employee->photo_url ? '' : 'd-none' }}">
                        @unless ($employee->photo_url)
                            <span class="avatar avatar-lg avatar-initials" data-photo-placeholder><i class="bi bi-person"></i></span>
                        @endunless
                    </div>
                    <label for="profile_photo" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-upload me-1"></i> {{ $employee->photo_url ? 'Change photo' : 'Upload photo' }}
                    </label>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/jpeg,image/png,image/webp"
                           class="visually-hidden @error('profile_photo') is-invalid @enderror" data-photo-input="#photoPreview">
                    <div class="form-text">JPG, PNG or WEBP, up to 2 MB.</div>
                    @error('profile_photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                    @if ($employee->profile_photo)
                        <div class="form-check d-inline-block mt-3">
                            <input type="hidden" name="remove_photo" value="0">
                            <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1" @checked(old('remove_photo'))>
                            <label class="form-check-label small" for="remove_photo">Remove current photo</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8 order-lg-1">
            <div class="card">
                <div class="card-header py-3"><h2 class="h6 mb-0">Employee details</h2></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" id="full_name" name="full_name" maxlength="150" required
                                   value="{{ old('full_name', $employee->full_name) }}"
                                   class="form-control @error('full_name') is-invalid @enderror">
                            @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" maxlength="255" required
                                   value="{{ old('email', $employee->email) }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone number <span class="text-danger">*</span></label>
                            <input type="tel" id="phone" name="phone" maxlength="20" required placeholder="+1 555-123-4567"
                                   value="{{ old('phone', $employee->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">Date of birth <span class="text-danger">*</span></label>
                            <input type="date" id="date_of_birth" name="date_of_birth" required max="{{ now()->subDay()->toDateString() }}"
                                   value="{{ old('date_of_birth', $employee->date_of_birth?->toDateString()) }}"
                                   class="form-control @error('date_of_birth') is-invalid @enderror">
                            @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <span class="form-label d-block">Gender <span class="text-danger">*</span></span>
                            <div class="d-flex flex-wrap gap-3 pt-1">
                                @foreach (\App\Models\Employee::GENDERS as $value => $label)
                                    <div class="form-check">
                                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender"
                                               id="gender_{{ $value }}" value="{{ $value }}" @checked(old('gender', $employee->gender) === $value) required>
                                        <label class="form-check-label" for="gender_{{ $value }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
                            @error('gender') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                            <select id="department_id" name="department_id" required class="form-select @error('department_id') is-invalid @enderror">
                                <option value="">Select a department</option>
                                @foreach ($departments as $id => $name)
                                    <option value="{{ $id }}" @selected((string) old('department_id', $employee->department_id) === (string) $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea id="address" name="address" rows="3" maxlength="500" required
                                      class="form-control @error('address') is-invalid @enderror">{{ old('address', $employee->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
                    <a href="{{ $employee->exists ? route('employees.show', $employee) : route('employees.index') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i> {{ $employee->exists ? 'Save changes' : 'Add employee' }}</button>
                </div>
            </div>
        </div>
    </div>
</form>

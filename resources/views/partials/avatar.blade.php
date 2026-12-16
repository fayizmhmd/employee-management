@php($size = $size ?? '')
@if ($employee->photo_url)
    <img src="{{ $employee->photo_url }}" alt="{{ $employee->full_name }}" class="avatar {{ $size }} object-fit-cover">
@else
    <span class="avatar {{ $size }} avatar-initials" aria-hidden="true">{{ $employee->initials }}</span>
@endif

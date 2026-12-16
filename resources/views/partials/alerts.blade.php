{{-- Flash notifications shown as toasts (top-right), plus a summary for validation errors. --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090">
    @foreach (['error' => ['text-bg-danger', 'exclamation-octagon-fill'], 'warning' => ['text-bg-warning', 'exclamation-triangle-fill']] as $type => [$class, $icon])
        @if (session($type))
            <div class="toast align-items-center border-0 {{ $class }}" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000" data-flash>
                <div class="d-flex">
                    <div class="toast-body"><i class="bi bi-{{ $icon }} me-2"></i>{{ session($type) }}</div>
                    <button type="button" class="btn-close {{ $type === 'warning' ? '' : 'btn-close-white' }} me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    @endforeach
</div>

@if ($errors->any())
    <div class="alert alert-danger d-flex gap-2" role="alert">
        <i class="bi bi-exclamation-circle-fill mt-1"></i>
        <div>
            <strong>Please fix the {{ $errors->count() === 1 ? 'error' : $errors->count().' errors' }} below.</strong>
        </div>
    </div>
@endif

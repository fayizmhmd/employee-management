{{-- One shared confirmation dialog. Any button with data-delete-url opens it (see public/js/app.js). --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" id="deleteForm">
            @csrf
            @method('DELETE')
            <div class="modal-body text-center p-4">
                <div class="delete-icon mb-3"><i class="bi bi-trash3"></i></div>
                <h2 class="h5 mb-2" id="deleteModalLabel">Delete <span data-delete-name></span>?</h2>
                <p class="text-secondary mb-0" data-delete-message>This action cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger px-4"><i class="bi bi-trash3 me-1"></i> Delete</button>
            </div>
        </form>
    </div>
</div>

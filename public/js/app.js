document.addEventListener('DOMContentLoaded', () => {
    // Show flash toasts.
    document.querySelectorAll('.toast[data-flash]').forEach((el) => bootstrap.Toast.getOrCreateInstance(el).show());

    // Shared delete confirmation dialog.
    const modalEl = document.getElementById('deleteModal');
    if (modalEl) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        const form = document.getElementById('deleteForm');

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-delete-url]');
            if (!trigger) return;
            e.preventDefault();

            form.action = trigger.dataset.deleteUrl;
            modalEl.querySelector('[data-delete-name]').textContent = trigger.dataset.deleteName || 'this item';
            modalEl.querySelector('[data-delete-message]').textContent =
                trigger.dataset.deleteMessage || 'This action cannot be undone.';
            modal.show();
        });

        form.addEventListener('submit', () => {
            form.querySelector('[type=submit]').disabled = true;
        });
    }

    // Live preview for the profile photo input.
    document.querySelectorAll('[data-photo-input]').forEach((input) => {
        const preview = document.querySelector(input.dataset.photoInput);
        const removeBox = document.getElementById('remove_photo');

        input.addEventListener('change', () => {
            const [file] = input.files;
            if (!file || !preview) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            document.querySelectorAll('[data-photo-placeholder]').forEach((p) => p.classList.add('d-none'));
            if (removeBox) removeBox.checked = false;
        });
    });

    // Prevent double submits on regular forms.
    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('[type=submit]').forEach((b) => {
                b.disabled = true;
                b.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-1"></span>');
            });
        });
    });

    // Auto-submit the department filter.
    document.querySelectorAll('[data-autosubmit]').forEach((el) => {
        el.addEventListener('change', () => el.form.submit());
    });
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
});

const deleteConfirmDialog = document.querySelector('#delete-confirm-dialog');

if (deleteConfirmDialog instanceof HTMLDialogElement) {
    const title = deleteConfirmDialog.querySelector('#delete-confirm-title');
    const message = deleteConfirmDialog.querySelector('#delete-confirm-message');
    const submit = deleteConfirmDialog.querySelector('#delete-confirm-submit');
    const cancel = deleteConfirmDialog.querySelector('#delete-confirm-cancel');
    const close = deleteConfirmDialog.querySelector('#delete-confirm-close');
    let pendingForm = null;

    document.addEventListener('click', (event) => {
        const trigger = event.target instanceof Element
            ? event.target.closest('[data-open-delete-confirm]')
            : null;

        if (!trigger) {
            return;
        }

        const form = trigger.closest('.delete-work-order-form');
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        pendingForm = form;
        title.textContent = form.dataset.confirmTitle || 'Delete work order?';
        message.textContent = form.dataset.confirmMessage || 'This action cannot be undone.';
        submit.textContent = form.dataset.confirmLabel || 'Delete work order';
        deleteConfirmDialog.showModal();
    });

    const closeDialog = () => {
        pendingForm = null;
        deleteConfirmDialog.close();
    };

    cancel.addEventListener('click', closeDialog);
    close.addEventListener('click', closeDialog);

    submit.addEventListener('click', () => {
        if (pendingForm instanceof HTMLFormElement) {
            pendingForm.requestSubmit();
        }
    });

    deleteConfirmDialog.addEventListener('click', (event) => {
        if (event.target === deleteConfirmDialog) {
            closeDialog();
        }
    });
}

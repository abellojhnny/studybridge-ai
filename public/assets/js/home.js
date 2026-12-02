(() => {
    const modalElement = document.getElementById('accountRequiredModal');

    if (!modalElement) {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    document.querySelectorAll('[data-download-modal]').forEach((button) => {
        button.addEventListener('click', () => {
            const resourceId = button.dataset.resource;
            const loginLink = modalElement.querySelector('a.btn-primary');

            if (loginLink && resourceId) {
                loginLink.href = loginLink.pathname
                    ? `${loginLink.origin}/login?return=${encodeURIComponent(`/resources/download?id=${resourceId}`)}`
                    : loginLink.href;
            }

            modal.show();
        });
    });
})();

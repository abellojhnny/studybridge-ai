document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#registerForm');

    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const password = form.elements.password.value;
        const confirmation = form.elements.password_confirmation.value;

        if (password !== confirmation) {
            event.preventDefault();
            form.elements.password_confirmation.setCustomValidity('Passwords do not match');
            form.elements.password_confirmation.reportValidity();
            return;
        }

        form.elements.password_confirmation.setCustomValidity('');
    });
});

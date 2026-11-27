document.addEventListener('DOMContentLoaded', () => {
    const $ = (id) => document.getElementById(id);
    const email = $('user_email');
    const password = $('user_password');
    const toggleBtn = $('togglePassword');
    const alertBox = $('clientAlert');

    const showAlert = (msg, type = 'error') => {
        if (!alertBox) return;
        alertBox.textContent = msg;
        alertBox.className = `alert-box alert-${type}`;
    };

    const fail = (e, input, msg) => {
        e.preventDefault();
        input?.closest('.input-group')?.classList.add('has-error');
        showAlert(msg);
        input?.focus();
    };

    toggleBtn?.addEventListener('click', () => {
        if (!password) return;
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggleBtn.classList.toggle('is-visible', show);
        toggleBtn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });

    [email, password].forEach((input) =>
        input?.addEventListener('input', () => input.closest('.input-group')?.classList.remove('has-error'))
    );

    $('loginForm')?.addEventListener('submit', (e) => {
        document.querySelectorAll('.input-group.has-error').forEach((el) => el.classList.remove('has-error'));
        const val = email?.value.trim() || '';

        if (!val) return fail(e, email, 'Please enter your email address.');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) return fail(e, email, 'Please enter a valid email address.');
        if (!password?.value) return fail(e, password, 'Please enter your password.');
    });

    $('forgotPasswordLink')?.addEventListener('click', (e) => {
        e.preventDefault();
        showAlert('Please contact your bakery administrator to reset your password.', 'info');
    });
});

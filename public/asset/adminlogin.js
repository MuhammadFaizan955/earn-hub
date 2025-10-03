document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('admin-login-form');
    const message = document.getElementById('admin-message');

    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        message.innerHTML = '';

        const usernameEmail = document.getElementById('username_email').value.trim();
        const password = document.getElementById('password').value;

        if (!usernameEmail || !password) {
            message.innerHTML = '<div class="message error">Please enter both username/email and password</div>';
            return;
        }

        try {
           const response = await fetch(form.action, {
    method: "POST",
    headers: {
        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
    },
    body: new URLSearchParams({
        email: usernameEmail,
        password: password
    })
});


            if (response.ok) {
                // اگر کامیاب ہو جائے تو dashboard پر redirect
                window.location.href = window.routes.Admin;
            } else {
                const error = await response.json();
                message.innerHTML = `<div class="message error">${error.message || 'Invalid username/email or password'}</div>`;
            }
        } catch (err) {
            message.innerHTML = '<div class="message error">Something went wrong. Please try again.</div>';
        }
    });
});

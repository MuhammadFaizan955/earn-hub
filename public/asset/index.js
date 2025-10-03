document.addEventListener('DOMContentLoaded', function () {
    const cta = document.getElementById('cta');

    if (!cta) return;

    if (user) {
        cta.innerHTML = `<a href="${window.routes.dashboard}" class="btn btn-primary">Go to Dashboard</a>`;
    } else {
        cta.innerHTML = `
            <a href="${window.routes.signup}" class="btn btn-primary">Get Started</a>
            <a href="${window.routes.login}" class="btn btn-secondary">Login</a>
        `;
    }
});

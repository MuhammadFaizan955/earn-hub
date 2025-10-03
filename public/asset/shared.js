
// shared.js

// --- User & Auth ---
function getCurrentUser() {
    return window.user; // passed from Blade via @json(auth()->user())
}

function requireAuth() {
    if (!window.user) {
        window.location.href = window.routes.login;
        return null;
    }
    return window.user;
}

function requireOwner() {
    const u = requireAuth();
    if (!u && u.role !== 1) {
        window.location.href = window.routes.dashboard;
        return null;
    }
    return u;
}

function formatCurrency(n) {
    return 'Rs. ' + Number(n || 0).toFixed(2);
}

// --- Navigation ---
function renderNav() {
    const nav = document.getElementById('nav-links');
    if (!nav) return;

    const user = getCurrentUser();
    if (user) {
        const adminLink = user.role === 1 ? `<a href="${window.routes.admin}">Admin</a>` : '';
        nav.innerHTML = `
            <a href="${window.routes.user.dashboard}">Dashboard</a>
            <a href="${window.routes.user.plans}">Plans</a>
            <a href="${window.routes.user.profile}">Profile</a>
            <a href="${window.routes.user.withdraw}">Withdraw</a>
            ${adminLink}
            <a id="logout-link">Logout</a>
        `;
        document.getElementById('logout-link').addEventListener('click', () => {
            fetch('/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } })
                .finally(() => { window.location.href = window.routes.login; });
        });
    } else {
        nav.innerHTML = `<a href="${window.routes.login}">Login</a><a href="${window.routes.signup}">Signup</a>`;
    }
}

// --- Fetch Plans ---
// --- Fetch Plans ---
async function getPlans() {
    const res = await fetch('/api/plans'); // ✅ fixed
    return res.ok ? await res.json() : [];
}


// --- Fetch User Withdrawals ---
async function getUserWithdrawals() {
    const res = await fetch('/withdraw');
    return res.ok ? await res.json() : [];
}

// --- Request Withdrawal ---
async function requestWithdrawal(data) {
    const res = await fetch('/withdraw', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    });
    return res.ok ? await res.json() : { error: 'Something went wrong' };
}

// --- Export helpers ---
window.EH = {
    renderNav,
    requireAuth,
    requireOwner,
    formatCurrency,
    getPlans,
    getUserWithdrawals,
    requestWithdrawal
};

document.addEventListener('DOMContentLoaded', renderNav);


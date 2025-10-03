// Grab elements using correct IDs from Blade
const form = document.getElementById('withdraw-form');
const message = document.getElementById('message');
const table = document.getElementById('withdrawals-table');

// Load withdrawals from backend
function load() {
    fetch('/withdraw') // 👈 create this route in Laravel to return user's withdrawals
        .then(res => res.json())
        .then(data => {
            table.innerHTML = '';
            data.slice().reverse().forEach(w => {
                const tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>Rs. ' + parseFloat(w.amount).toFixed(2) + '</td>' +
                    '<td>' + (w.method || '-') + '</td>' +
                    '<td>' + (w.account_name ? (w.account_name + ' / ' + w.account_number) : '-') + '</td>' +
                    '<td>' + w.status + '</td>' +
                    '<td>' + new Date(w.requested_at).toLocaleString() + '</td>';
                table.appendChild(tr);
            });
        })
        .catch(err => {
            console.error('Error loading withdrawals:', err);
        });
}

form.addEventListener('submit', function (e) {
    e.preventDefault();
    message.innerHTML = '';

    const method = document.getElementById('method').value;
    const accountName = document.getElementById('account_name').value.trim();
    const accountNumber = document.getElementById('account_number').value.trim();
    const amount = parseFloat(document.getElementById('amount').value);

    if (!method) { message.innerHTML = '<div class="message error">Select a withdrawal method</div>'; return; }
    if (!accountName) { message.innerHTML = '<div class="message error">Enter account holder name</div>'; return; }
    if (!accountNumber) { message.innerHTML = '<div class="message error">Enter account number</div>'; return; }
    if (!amount || amount <= 0) { message.innerHTML = '<div class="message error">Enter a valid amount</div>'; return; }
    if (amount < 60) { message.innerHTML = '<div class="message error">Minimum withdrawal is Rs. 60</div>'; return; }
    if (amount > user.balance) { message.innerHTML = '<div class="message error">Insufficient balance</div>'; return; }

    fetch('/withdraw', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            method,
            account_name: accountName,
            account_number: accountNumber,
            amount
        })
    })
    .then(res => res.json())
    .then(data => {
        message.innerHTML = '<div class="message success">' + data.message + '</div>';
        form.reset();
        load();
    })
    .catch(err => {
        message.innerHTML = '<div class="message error">Something went wrong</div>';
        console.error(err);
    });
});

// Load withdrawals on page load
load();

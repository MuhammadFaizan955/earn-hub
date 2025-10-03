document.addEventListener('DOMContentLoaded', function () {
    const user = window.user;

    if (!user) {
        document.getElementById('welcome').textContent = 'Welcome, Guest!';
        return;
    }

    document.getElementById('welcome').textContent = 'Welcome, ' + user.username + '!';

    // === Helper for currency ===
    function formatCurrency(amount) {
        return "Rs. " + Number(amount).toFixed(2);
    }

    // === Fetch user stats from backend ===
   async function getUserStats() {
    const res = await fetch(`/user/api/dashboard`);
    return await res.json();
}

    // === Fetch ads from backend ===
    async function getAds() {
        const res = await fetch(`/api/ads`);
        return await res.json();
    }

    // === Update Plan Status ===
    function updatePlanStatus(userActivePlan) {
        const planStatus = document.getElementById('plan-status');

        if (userActivePlan) {
            const purchaseDate = new Date(userActivePlan.purchased_at);
            const expiryDate = new Date(purchaseDate);
            expiryDate.setDate(expiryDate.getDate() + userActivePlan.duration);

            const perAdEarnings = userActivePlan.daily_earning / userActivePlan.ads_per_day;
            const todayViews = userActivePlan.today_views || 0;
            const remainingViews = userActivePlan.ads_per_day - todayViews;

            planStatus.innerHTML = `
                <div style="margin-bottom: 0.5rem;">
                  <strong>${userActivePlan.name}</strong>
                </div>
                <div style="font-size: 0.9rem;">
                  ${remainingViews} ads remaining today
                </div>
                <div style="font-size: 0.9rem;">
                  Earns: ${formatCurrency(perAdEarnings)} per ad
                </div>
                <div style="font-size: 0.9rem;">
                  Daily: ${formatCurrency(userActivePlan.daily_earnings)}
                </div>
                <div style="font-size: 0.8rem; color: rgba(255,255,255,0.7);">
                  Expires: ${expiryDate.toLocaleDateString()}
                </div>
            `;
        } else {
            planStatus.innerHTML = `
                <div style="margin-bottom: 0.5rem;">
                  <strong>No active plan</strong>
                </div>
                <div style="font-size: 0.9rem;">
                  Purchase a plan to watch ads
                </div>
            `;
        }
    }

    // === Refresh Stats (from backend) ===
    async function refreshStats() {
        const stats = await getUserStats();

        document.getElementById('current-balance').textContent = formatCurrency(stats.balance);
        document.getElementById('total-earned').textContent = formatCurrency(stats.total_earned);
        document.getElementById('today-earnings').textContent = formatCurrency(stats.today_earnings);
        document.getElementById('total-views').textContent = String(stats.total_views);

        updatePlanStatus(stats.active_plan);

        // Recent Earnings
        const tbody = document.getElementById('recent-earnings');
        const recentWrap = document.getElementById('recent-earnings-wrap');
        tbody.innerHTML = '';

        if (stats.recent_earnings.length) {
            recentWrap.style.display = '';
            stats.recent_earnings.forEach(e => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${formatCurrency(e.amount)}</td>
                    <td>${e.source}</td>
                    <td>${new Date(e.created_at).toLocaleString()}</td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            recentWrap.style.display = 'none';
        }
    }

    // === Render Ads ===
    async function renderAds() {
        const grid = document.getElementById('ads-grid');
        const stats = await getUserStats();
        const activePlan = stats.active_plan;

        if (!activePlan) {
            grid.innerHTML = `
                <div class="dashboard-card" style="grid-column: 1 / -1; text-align: center;">
                  <h3>No Active Plan</h3>
                  <p>You need to purchase a plan to watch ads and earn money</p>
                  <a href="${window.routes.plans}" class="btn btn-primary">View Plans</a>
                </div>
            `;
            return;
        }

        if (activePlan.today_views >= activePlan.ads_per_day) {
            grid.innerHTML = `
                <div class="dashboard-card" style="grid-column: 1 / -1; text-align: center;">
                  <h3>Daily Limit Reached</h3>
                  <p>You've watched ${activePlan.today_views} ads today. Come back tomorrow!</p>
                </div>
            `;
            return;
        }

        const ads = await getAds();
        grid.innerHTML = '';

        if (!ads.length) {
            grid.innerHTML = `
                <div class="dashboard-card" style="grid-column: 1 / -1; text-align: center;">
                  <h3>No Ads Available</h3>
                  <p>Check back later</p>
                </div>
            `;
            return;
        }

        const perAdEarnings = activePlan.daily_earning / activePlan.ads_per_day;

        ads.forEach(ad => {
            const card = document.createElement('div');
            card.className = 'ad-card';
            card.innerHTML = `
                <h3>${ad.title}</h3>
                <p>${ad.description}</p>
                <button class="btn btn-primary">Watch & Earn ${formatCurrency(perAdEarnings)}</button>
            `;
            card.querySelector('button').addEventListener('click', () => watchAd(ad.id, perAdEarnings));
            grid.appendChild(card);
        });
    }

    // === Watch Ad (send to backend) ===
    async function watchAd(adId, reward) {
        const res = await fetch(`/api/watch-ad`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ user_id: user.id, ad_id: adId })
        });

        const data = await res.json();
        if (data.success) {
            alert(`You earned ${formatCurrency(reward)}!`);
            refreshStats();
            renderAds();
        } else {
            alert(data.message || "Something went wrong!");
        }
    }

    // Run on page load
    refreshStats();
    renderAds();
});

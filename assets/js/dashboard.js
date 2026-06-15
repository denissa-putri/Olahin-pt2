async function loadDashboard() {
    try {
        const res  = await fetch('../api/get_dashboard_data.php');
        if (res.status === 401) { window.location.href = 'login.html'; return; }
        const data = await res.json();

        if (!data.success) return;

        const welcomeEl = document.getElementById('welcome-text');
        if (welcomeEl) {
            const hour = new Date().getHours();
            let greeting = hour < 11 ? 'Selamat pagi' : hour < 15 ? 'Selamat siang' : hour < 18 ? 'Selamat sore' : 'Selamat malam';
            welcomeEl.innerHTML = `${greeting}, <span>${data.username}!</span> 👋`;
        }

        if (data.budget) {
            const spent   = parseInt(data.budget.total_pengeluaran_aktual) || 0;
            const limit   = parseInt(data.budget.target_bulanan)           || 1;
            const pct     = Math.min((spent / limit) * 100, 100);
            const remaining = Math.max(limit - spent, 0);

            const spentEl = document.getElementById('budget-spent');
            const barEl   = document.getElementById('budget-bar');
            const statusEl= document.getElementById('budget-status');

            if (spentEl)  spentEl.textContent = 'Rp ' + spent.toLocaleString('id-ID');
            if (statusEl) statusEl.textContent = 'Sisa Rp ' + remaining.toLocaleString('id-ID') + ' dari limit bulanan';
            if (barEl) {
                setTimeout(() => { barEl.style.width = pct + '%'; }, 100);
                if (pct > 85) barEl.classList.add('danger');
            }
        }

        if (data.news && data.news.length > 0) {
            const newsContainer = document.getElementById('news-container');
            if (newsContainer) {
                newsContainer.innerHTML = data.news.map(n => `
                    <a href="${n.link_tujuan}" class="news-card" target="_blank">
                        <div class="news-img"><img src="${n.gambar_url}" alt="${n.judul}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=400&q=60'"></div>
                        <div class="news-body">
                            <p class="news-views">👁️ ${n.views} views</p>
                            <p class="news-title">${n.judul}</p>
                        </div>
                    </a>
                `).join('');
            }
        }

        if (data.recipes && data.recipes.length > 0) {
            const recipeContainer = document.getElementById('recipe-container');
            if (recipeContainer) {
                recipeContainer.innerHTML = data.recipes.map(r => `
                    <div class="recipe-card">
                        <div class="recipe-thumb"><img src="${r.gambar}" alt="${r.judul}" loading="lazy"></div>
                        <div class="recipe-body">
                            <p class="recipe-tag">⭐ ${r.rating}</p>
                            <h3 class="recipe-title">${r.judul}</h3>
                            <div class="recipe-meta">
                                <span>⏱️ ${r.waktu}</span>
                                <span>👤 ${r.porsi}</span>
                                <span>📊 ${r.kesulitan}</span>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        }

    } catch (err) {
        console.error('Dashboard load error:', err);
    }
}

async function logoutUser() {
    await fetch('../api/logout.php', { method: 'POST' });
    window.location.href = 'login.html';
}

document.addEventListener('DOMContentLoaded', loadDashboard);

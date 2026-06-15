const API_URL = '../api/recipes.php';

async function loadRecipes() {
    try {
        const res = await fetch(API_URL);
        if (res.status === 401) { window.location.href = 'login.html'; return; }
        const data = await res.json();
        
        const grid = document.getElementById('recipe-grid');
        if (!grid) return;
        
        grid.innerHTML = '';
        
        if (!data.data || data.data.length === 0) {
            grid.innerHTML = `
                <div class="resep-empty">
                    <span>🍳</span>
                    <p>Belum ada resep yang tersimpan.</p>
                </div>
            `;
            return;
        }

        data.data.forEach(item => {
            const card = document.createElement('div');
            card.className = 'resep-card';
            
            const firstLetter = item.title ? item.title.charAt(0).toUpperCase() : '?';
            
            card.innerHTML = `
                <div class="resep-thumb">${firstLetter}</div>
                <div class="resep-body">
                    <p class="resep-cat">Resep Anda</p>
                    <h3 class="resep-title">${item.title}</h3>
                    <div class="resep-meta">
                        <span class="resep-time">⏱️ ${item.waktu_memasak || '30 Min'}</span>
                        <span class="resep-time">👤 ${item.porsi || '1 Porsi'}</span>
                        <span class="resep-time">📊 ${item.kesulitan || 'Mudah'}</span>
                    </div>
                    <button class="resep-btn">Lihat Detail</button>
                </div>
            `;
            
            card.addEventListener('click', () => {
                sessionStorage.setItem('current_recipe', JSON.stringify(item));
                window.location.href = 'detail_resep.html';
            });
            
            grid.appendChild(card);
        });

    } catch (err) {
        console.error('Recipes load error:', err);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadRecipes();
});

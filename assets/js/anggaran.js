let currentWeek    = 1;
let editingGrocery = null;
const API_URL      = '../api/get_budget_data.php';
const MANAGE_URL   = '../api/manage_grocery.php';
const DAYS         = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

async function loadBudget() {
    try {
        const res  = await fetch(`${API_URL}?week=${currentWeek}`);
        if (res.status === 401) { window.location.href = 'login.html'; return; }
        const data = await res.json();

        if (!data.success) return;

        if (data.budget) {
            const spent     = parseInt(data.budget.total_pengeluaran_aktual) || 0;
            const limit     = parseInt(data.budget.target_bulanan)           || 0;
            const remaining = Math.max(limit - spent, 0);
            const pct       = limit > 0 ? Math.min((spent / limit) * 100, 100) : 0;

            const totalEl   = document.getElementById('budget-total');
            const subEl     = document.getElementById('budget-sub');
            const barEl     = document.getElementById('budget-bar');

            if (totalEl) totalEl.textContent = 'Rp ' + spent.toLocaleString('id-ID');
            if (subEl)   subEl.textContent   = 'Sisa Rp ' + remaining.toLocaleString('id-ID') + ' · Limit Rp ' + limit.toLocaleString('id-ID');
            if (barEl) {
                setTimeout(() => { barEl.style.width = pct + '%'; }, 100);
                barEl.classList.toggle('danger', pct > 85);
            }
        }

        renderKanban(data.groceries || {});
        renderChart(data.weekly_chart || {});
    } catch (err) {
        console.error('Anggaran load error:', err);
    }
}

function renderKanban(groceries) {
    DAYS.forEach(day => {
        const colBody = document.getElementById('col-' + day);
        if (!colBody) return;
        const items = groceries[day] || [];
        colBody.innerHTML = '';

        items.forEach(item => {
            const card = document.createElement('div');
            card.className = 'grocery-card';
            card.innerHTML = `
                <button class="grocery-delete" data-id="${item.id_grocery}">×</button>
                <p class="grocery-name">${item.nama_barang}</p>
                <p class="grocery-qty">${item.kuantitas}</p>
                <p class="grocery-price">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</p>
            `;
            card.querySelector('.grocery-delete').addEventListener('click', (e) => {
                e.stopPropagation();
                deleteGrocery(parseInt(item.id_grocery));
            });
            card.addEventListener('click', () => openGroceryModal(day, item));
            colBody.appendChild(card);
        });

        const addBtn = document.createElement('button');
        addBtn.className     = 'kanban-add-btn';
        addBtn.textContent   = '+ Tambah';
        addBtn.dataset.day   = day;
        addBtn.addEventListener('click', () => openGroceryModal(day, null));
        colBody.appendChild(addBtn);
    });
}

function renderChart(weekly) {
    const maxVal = Math.max(...Object.values(weekly), 1);
    for (let w = 1; w <= 4; w++) {
        const barEl  = document.getElementById('bar-w' + w);
        const valEl  = document.getElementById('val-w' + w);
        if (!barEl) continue;
        const val    = weekly[w] || 0;
        const height = Math.max((val / maxVal) * 130, 4);
        barEl.style.height = height + 'px';
        barEl.classList.toggle('active', w === currentWeek);
        if (valEl) valEl.textContent = val > 0 ? 'Rp ' + (val / 1000).toFixed(0) + 'k' : '-';
    }
}

function openGroceryModal(day, item) {
    editingGrocery = item;
    const modal    = document.getElementById('modal-grocery');
    const titleEl  = document.getElementById('modal-grocery-title');
    const daySelect= document.getElementById('grocery-day');
    const nameInput= document.getElementById('grocery-name');
    const qtyInput = document.getElementById('grocery-qty');
    const priceInput=document.getElementById('grocery-price');
    const catInput = document.getElementById('grocery-category');

    titleEl.textContent       = item ? 'Edit Belanjaan' : 'Tambah Belanjaan';
    daySelect.value           = day;
    nameInput.value           = item ? item.nama_barang : '';
    qtyInput.value            = item ? item.kuantitas   : '';
    priceInput.value          = item ? item.harga       : '';
    catInput.value            = item ? (item.kategori || 'Lainnya') : 'Lainnya';

    modal.classList.add('active');
    nameInput.focus();
}

function closeGroceryModal() {
    document.getElementById('modal-grocery').classList.remove('active');
    editingGrocery = null;
}

async function submitGrocery(e) {
    e.preventDefault();
    const day      = document.getElementById('grocery-day').value;
    const name     = document.getElementById('grocery-name').value.trim();
    const qty      = document.getElementById('grocery-qty').value.trim();
    const price    = parseInt(document.getElementById('grocery-price').value) || 0;
    const category = document.getElementById('grocery-category').value;

    if (!name || !qty || price <= 0 || !day) { alert('Semua field wajib diisi.'); return; }

    const action  = editingGrocery ? 'update' : 'create';
    const payload = { action, nama_barang: name, kuantitas: qty, harga: price, kategori: category, hari: day, minggu_ke: currentWeek };
    if (editingGrocery) payload.id_grocery = editingGrocery.id_grocery;

    try {
        const res  = await fetch(MANAGE_URL, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        const data = await res.json();
        if (data.success) { closeGroceryModal(); loadBudget(); }
        else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

async function deleteGrocery(id) {
    if (!confirm('Hapus belanjaan ini?')) return;
    try {
        const res  = await fetch(MANAGE_URL, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'delete', id_grocery: id, minggu_ke: currentWeek }) });
        const data = await res.json();
        if (data.success) loadBudget();
        else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

function switchWeek(week) {
    currentWeek = week;
    document.querySelectorAll('.week-btn').forEach(btn => {
        btn.classList.toggle('active', parseInt(btn.dataset.week) === currentWeek);
    });
    loadBudget();
}

document.addEventListener('DOMContentLoaded', () => {
    loadBudget();

    document.querySelectorAll('.week-btn').forEach(btn => {
        btn.addEventListener('click', () => switchWeek(parseInt(btn.dataset.week)));
    });

    const form = document.getElementById('form-grocery');
    if (form) form.addEventListener('submit', submitGrocery);

    const closeBtn = document.getElementById('modal-grocery-close');
    if (closeBtn)   closeBtn.addEventListener('click', closeGroceryModal);

    document.getElementById('modal-grocery').addEventListener('click', (e) => {
        if (e.target === e.currentTarget) closeGroceryModal();
    });
});

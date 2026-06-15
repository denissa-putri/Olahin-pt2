const API_INVENTORY = '../api/inventory.php';
const API_BELANJA   = '../api/daftar_belanja.php';

let inventoryData = [];
let belanjaData   = [];

// ============ INVENTORY (Kulkas) ============
async function loadInventory() {
    try {
        const res = await fetch(API_INVENTORY);
        if (res.status === 401) { window.location.href = 'login.html'; return; }
        const data = await res.json();

        inventoryData = data || [];
        applyFilters();
    } catch (err) {
        console.error('Inventory load error:', err);
    }
}

function applyFilters() {
    const searchVal   = (document.getElementById('search-bahan')?.value || '').toLowerCase();
    const katFilter   = document.getElementById('filter-kategori')?.value || '';
    const statusFilter= document.getElementById('filter-status')?.value || '';

    let filtered = inventoryData.filter(item => {
        const matchName   = item.ingredient_name.toLowerCase().includes(searchVal);
        const matchKat    = !katFilter || item.category === katFilter;
        const daysLeft    = parseInt(item.days_left);
        let status = 'Aman';
        if (daysLeft < 0) status = 'Kadaluarsa';
        else if (daysLeft <= 3) status = 'Hampir';
        const matchStatus = !statusFilter || status === statusFilter;
        return matchName && matchKat && matchStatus;
    });

    renderInventoryTable(filtered);
    updateStats();
}

function updateStats() {
    let hampir = 0;
    let kadaluarsa = 0;

    inventoryData.forEach(item => {
        const daysLeft = parseInt(item.days_left);
        if (daysLeft < 0) kadaluarsa++;
        else if (daysLeft <= 3) hampir++;
    });

    const hampirEl = document.getElementById('stat-hampir');
    const kadEl    = document.getElementById('stat-kadaluarsa');
    if (hampirEl) hampirEl.textContent = hampir + ' Bahan';
    if (kadEl) kadEl.textContent = kadaluarsa + ' Bahan';

    // Populate kategori filter
    const katFilter = document.getElementById('filter-kategori');
    if (katFilter && katFilter.options.length <= 1) {
        const categories = [...new Set(inventoryData.map(i => i.category).filter(Boolean))];
        categories.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            katFilter.appendChild(opt);
        });
    }
}

function renderInventoryTable(data) {
    const tbody = document.getElementById('bahan-tbody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="table-empty">Belum ada bahan di kulkas.</td></tr>';
        return;
    }

    data.forEach(item => {
        const tr = document.createElement('tr');

        const daysLeft = parseInt(item.days_left);
        let badgeClass = 'badge-safe';
        let badgeText  = 'Aman';
        if (daysLeft < 0) { badgeClass = 'badge-danger'; badgeText = 'Kadaluarsa'; }
        else if (daysLeft <= 3) { badgeClass = 'badge-warning'; badgeText = 'Hampir'; }

        // Format dates
        const tanggalBeli = item.tanggal_beli || '-';
        const tanggalKad  = item.expiry_date || '-';

        tr.innerHTML = `
            <td class="item-name-cell">${item.ingredient_name}</td>
            <td><span class="cat-tag">${item.category || '-'}</span></td>
            <td>${item.quantity}</td>
            <td>${tanggalBeli}</td>
            <td>${tanggalKad}</td>
            <td><span class="badge ${badgeClass}">${badgeText}</span></td>
            <td>
                <button class="action-btn" title="Edit">✏️</button>
                <button class="action-btn del-btn" data-id="${item.id}" title="Hapus">🗑️</button>
            </td>
        `;

        const delBtn = tr.querySelector('.del-btn');
        delBtn.addEventListener('click', () => deleteInventory(item.id));

        tbody.appendChild(tr);
    });
}

async function deleteInventory(id) {
    if (!confirm('Yakin ingin menghapus bahan ini?')) return;
    try {
        const res = await fetch(API_INVENTORY, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id })
        });
        const data = await res.json();
        if (data.success) loadInventory();
        else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan koneksi.'); }
}

// ============ DAFTAR BELANJA ============
async function loadBelanja() {
    try {
        const res = await fetch(API_BELANJA);
        const data = await res.json();
        if (data.success) {
            belanjaData = data.data;
            renderBelanjaTable();
            document.getElementById('belanja-total').textContent = 'Rp ' + parseInt(data.total_estimasi).toLocaleString('id-ID');
        }
    } catch (err) { console.error('Belanja load error:', err); }
}

function renderBelanjaTable() {
    const tbody = document.getElementById('belanja-tbody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (!belanjaData || belanjaData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="table-empty">Daftar belanja kosong. 🎉</td></tr>';
        return;
    }

    belanjaData.forEach(item => {
        const tr = document.createElement('tr');
        const isComplete = parseInt(item.status_beli) === 1;
        const estimasi = parseInt(item.estimasi_total || 0);

        tr.innerHTML = `
            <td class="item-name-cell" style="${isComplete ? 'text-decoration:line-through;color:var(--text-light);':''}">${item.nama_bahan || 'Bahan #' + item.id_bahan}</td>
            <td>${item.jumlah_kurang} ${item.satuan_terkecil || ''}</td>
            <td style="font-weight:700;">Rp ${estimasi.toLocaleString('id-ID')}</td>
            <td>
                ${isComplete
                    ? '<span class="belanja-complete-btn completed">✅ Selesai</span>'
                    : `<button class="belanja-complete-btn" data-id="${item.id_belanja}">>> Selesai Belanja</button>`}
                <button class="belanja-delete-btn" data-id="${item.id_belanja}" title="Hapus">🗑️</button>
            </td>
        `;

        if (!isComplete) {
            tr.querySelector('.belanja-complete-btn').addEventListener('click', () => completeBelanja(item.id_belanja));
        }
        tr.querySelector('.belanja-delete-btn').addEventListener('click', () => deleteBelanja(item.id_belanja));

        tbody.appendChild(tr);
    });
}

async function completeBelanja(id) {
    try {
        const res = await fetch(API_BELANJA, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'complete', id_belanja: id })
        });
        const data = await res.json();
        if (data.success) loadBelanja();
        else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

async function deleteBelanja(id) {
    if (!confirm('Hapus item ini dari daftar belanja?')) return;
    try {
        const res = await fetch(API_BELANJA, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', id_belanja: id })
        });
        const data = await res.json();
        if (data.success) loadBelanja();
        else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

// ============ MODAL & SUBMIT ============
function openModal() {
    document.getElementById('modal-bahan').classList.add('active');
    document.getElementById('bahan-name').focus();
}

function closeModal() {
    document.getElementById('modal-bahan').classList.remove('active');
}

async function submitBahan(e) {
    e.preventDefault();

    const name = document.getElementById('bahan-name').value.trim();
    const cat  = document.getElementById('bahan-category').value.trim();
    const qty  = document.getElementById('bahan-qty').value.trim();
    const exp  = document.getElementById('bahan-exp').value;

    if (!name || !qty || !exp) {
        alert('Mohon lengkapi semua field.');
        return;
    }

    try {
        const res = await fetch(API_INVENTORY, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ingredient_name: name, category: cat, quantity: qty, expiry_date: exp })
        });
        const data = await res.json();
        if (data.success) {
            closeModal();
            document.getElementById('form-bahan').reset();
            loadInventory();
        } else {
            alert(data.message);
        }
    } catch (err) { alert('Terjadi kesalahan koneksi.'); }
}

function filterByStatus(status) {
    const select = document.getElementById('filter-status');
    if (select) {
        select.value = status;
        applyFilters();
    }
}

// ============ MODAL BELANJA ============
function openBelanjaModal() {
    document.getElementById('modal-belanja').classList.add('active');
    loadMasterBahan();
}

function closeBelanjaModal() {
    document.getElementById('modal-belanja').classList.remove('active');
}

async function loadMasterBahan() {
    try {
        const res = await fetch('../api/get_master_bahan.php');
        const data = await res.json();
        const select = document.getElementById('belanja-id-bahan');
        if (data.success && select) {
            select.innerHTML = '<option value="">-- Pilih Bahan --</option>';
            data.data.forEach(b => {
                const opt = document.createElement('option');
                opt.value = b.id_bahan;
                opt.textContent = `${b.nama_bahan} (${b.satuan_terkecil})`;
                select.appendChild(opt);
            });
        }
    } catch (err) { console.error('Error load master bahan', err); }
}

async function submitBelanja(e) {
    e.preventDefault();
    const idBahan = document.getElementById('belanja-id-bahan').value;
    const qty = document.getElementById('belanja-qty').value;

    if (!idBahan || !qty) { alert('Lengkapi data belanja.'); return; }

    try {
        const res = await fetch(API_BELANJA, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'add', id_bahan: idBahan, jumlah_kurang: qty })
        });
        const data = await res.json();
        if (data.success) {
            closeBelanjaModal();
            document.getElementById('form-belanja').reset();
            loadBelanja();
        } else {
            alert(data.message);
        }
    } catch (err) { alert('Terjadi kesalahan koneksi.'); }
}

// ============ INIT ============
function initKelolaBahan() {
    loadInventory();
    loadBelanja();

    const btnTambah = document.getElementById('btn-tambah-bahan');
    if (btnTambah) btnTambah.addEventListener('click', openModal);

    const formBahan = document.getElementById('form-bahan');
    if (formBahan) formBahan.addEventListener('submit', submitBahan);

    const btnClose = document.getElementById('modal-bahan-close');
    if (btnClose) btnClose.addEventListener('click', closeModal);

    const modalBahan = document.getElementById('modal-bahan');
    if (modalBahan) {
        modalBahan.addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeModal();
        });
    }

    // Filters
    const searchInput = document.getElementById('search-bahan');
    if (searchInput) searchInput.addEventListener('input', applyFilters);

    const filterKat = document.getElementById('filter-kategori');
    if (filterKat) filterKat.addEventListener('change', applyFilters);

    const filterStatus = document.getElementById('filter-status');
    if (filterStatus) filterStatus.addEventListener('change', applyFilters);

    // Belanja Events
    const btnTambahBelanja = document.getElementById('btn-tambah-belanja');
    if (btnTambahBelanja) btnTambahBelanja.addEventListener('click', openBelanjaModal);

    const btnCloseBelanja = document.getElementById('modal-belanja-close');
    if (btnCloseBelanja) btnCloseBelanja.addEventListener('click', closeBelanjaModal);

    const formBelanja = document.getElementById('form-belanja');
    if (formBelanja) formBelanja.addEventListener('submit', submitBelanja);

    const modalBelanja = document.getElementById('modal-belanja');
    if (modalBelanja) {
        modalBelanja.addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeBelanjaModal();
        });
    }
}

initKelolaBahan();

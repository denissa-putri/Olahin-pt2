const API_BAHAN = '../api/admin_kelola_bahan.php';
const API_KAT   = '../api/admin_kategori_bahan.php';

let bahanData = [];
let katData   = [];

async function loadKategori() {
    try {
        const res = await fetch(API_KAT);
        if (res.status === 401 || res.status === 403) { window.location.href = 'login.html'; return; }
        const data = await res.json();
        if (data.success) {
            katData = data.data;
            populateKategoriSelects();
        }
    } catch (err) { console.error('Kategori load error:', err); }
}

async function loadBahan() {
    try {
        const res = await fetch(API_BAHAN);
        if (res.status === 401 || res.status === 403) { window.location.href = 'login.html'; return; }
        const data = await res.json();
        if (data.success) {
            bahanData = data.data;
            renderBahanTable();
        }
    } catch (err) { console.error('Bahan load error:', err); }
}

function populateKategoriSelects() {
    const selectAdd = document.getElementById('add-kat');
    const selectEdit= document.getElementById('edit-kat');
    const options   = `<option value="">Pilih Kategori</option>` + katData.map(k => `<option value="${k.id_kategori}">${k.nama_kategori}</option>`).join('');
    if (selectAdd)  selectAdd.innerHTML  = options;
    if (selectEdit) selectEdit.innerHTML = options;
}

function renderBahanTable(filter = '') {
    const tbody = document.getElementById('admin-bahan-tbody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    const filtered = bahanData.filter(b => b.nama_bahan.toLowerCase().includes(filter.toLowerCase()));
    
    if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:30px;">Tidak ada data bahan ditemukan.</td></tr>`;
        return;
    }

    filtered.forEach((b, i) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${i + 1}</td>
            <td>
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="admin-bahan-icon">🥑</div>
                    <span style="font-weight:700; color:var(--text-dark);">${b.nama_bahan}</span>
                </div>
            </td>
            <td><span class="admin-kat-badge">${b.nama_kategori || '-'}</span></td>
            <td><span class="admin-satuan-badge">${b.satuan_terkecil}</span></td>
            <td style="font-weight:700; color:var(--text-dark);">Rp ${parseInt(b.harga_estimasi).toLocaleString('id-ID')}</td>
            <td>
                <div class="admin-row-actions">
                    <button class="admin-edit-btn" title="Edit">✏️</button>
                    <button class="admin-del-btn" title="Hapus">🗑️</button>
                </div>
            </td>
        `;

        tr.querySelector('.admin-edit-btn').addEventListener('click', () => openEditModal(b));
        tr.querySelector('.admin-del-btn').addEventListener('click', () => deleteBahan(b.id_bahan));
        
        tbody.appendChild(tr);
    });
}

function openAddModal() {
    document.getElementById('modal-add-bahan').classList.add('active');
    document.getElementById('add-nama').focus();
}

function openEditModal(b) {
    document.getElementById('edit-id').value     = b.id_bahan;
    document.getElementById('edit-nama').value   = b.nama_bahan;
    document.getElementById('edit-kat').value    = b.id_kategori;
    document.getElementById('edit-satuan').value = b.satuan_terkecil;
    document.getElementById('edit-harga').value  = b.harga_estimasi;
    document.getElementById('modal-edit-bahan').classList.add('active');
}

function closeModals() {
    document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
}

async function handleAdd(e) {
    e.preventDefault();
    const nama   = document.getElementById('add-nama').value.trim();
    const kat    = document.getElementById('add-kat').value;
    const satuan = document.getElementById('add-satuan').value.trim();
    const harga  = document.getElementById('add-harga').value;

    if (!nama || !kat) return alert('Nama dan kategori wajib diisi.');

    try {
        const res = await fetch(API_BAHAN, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'create', nama_bahan: nama, id_kategori: kat, satuan_terkecil: satuan, harga_estimasi: harga })
        });
        const data = await res.json();
        if (data.success) {
            closeModals();
            document.getElementById('form-add-bahan').reset();
            loadBahan();
        } else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

async function handleEdit(e) {
    e.preventDefault();
    const id     = document.getElementById('edit-id').value;
    const nama   = document.getElementById('edit-nama').value.trim();
    const kat    = document.getElementById('edit-kat').value;
    const satuan = document.getElementById('edit-satuan').value.trim();
    const harga  = document.getElementById('edit-harga').value;

    try {
        const res = await fetch(API_BAHAN, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'update', id_bahan: id, nama_bahan: nama, id_kategori: kat, satuan_terkecil: satuan, harga_estimasi: harga })
        });
        const data = await res.json();
        if (data.success) {
            closeModals();
            loadBahan();
        } else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

async function deleteBahan(id) {
    if (!confirm('Yakin ingin menghapus bahan ini?')) return;
    try {
        const res = await fetch(API_BAHAN, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', id_bahan: id })
        });
        const data = await res.json();
        if (data.success) loadBahan();
        else alert(data.message);
    } catch (err) { alert('Terjadi kesalahan.'); }
}

async function logoutAdmin() {
    await fetch('../api/logout.php', { method: 'POST' });
    window.location.href = 'login.html';
}

document.addEventListener('DOMContentLoaded', async () => {
    await loadKategori();
    await loadBahan();

    const searchInput = document.getElementById('search-bahan');
    if (searchInput) searchInput.addEventListener('input', (e) => renderBahanTable(e.target.value));

    const btnAddBahan = document.getElementById('btn-add-bahan');
    if (btnAddBahan) btnAddBahan.addEventListener('click', openAddModal);

    const formAdd = document.getElementById('form-add-bahan');
    if (formAdd) formAdd.addEventListener('submit', handleAdd);

    const formEdit = document.getElementById('form-edit-bahan');
    if (formEdit) formEdit.addEventListener('submit', handleEdit);

    document.querySelectorAll('.modal-close').forEach(btn => btn.addEventListener('click', closeModals));
    document.querySelectorAll('.modal-overlay').forEach(m => {
        m.addEventListener('click', (e) => { if (e.target === m) closeModals(); });
    });
});

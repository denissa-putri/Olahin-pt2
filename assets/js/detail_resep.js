document.addEventListener('DOMContentLoaded', () => {
    const recipeData = sessionStorage.getItem('current_recipe');

    if (!recipeData) {
        window.location.href = 'resep.html';
        return;
    }

    const recipe = JSON.parse(recipeData);

    // Fill basic info
    const titleEl = document.getElementById('detail-title');
    const thumbEl = document.getElementById('detail-thumb');
    const instEl  = document.getElementById('detail-instructions');

    if (titleEl) titleEl.textContent = recipe.title;
    if (thumbEl) thumbEl.textContent = recipe.title ? recipe.title.charAt(0).toUpperCase() : '?';
    if (instEl)  instEl.textContent  = recipe.instructions;

    const diffEl = document.getElementById('detail-diff');
    const timeEl = document.getElementById('detail-time');
    const portEl = document.getElementById('detail-porsi');

    if (diffEl) diffEl.textContent = `Kesulitan: ${recipe.kesulitan || 'Mudah'}`;
    if (timeEl) timeEl.textContent = `Waktu: ${recipe.waktu_memasak || '30 Min'}`;
    if (portEl) portEl.textContent = `Porsi: ${recipe.porsi || '1 Porsi'}`;

    // Fill bahan list
    renderBahanList(recipe.bahan || []);

    // Load catatan
    loadCatatan(recipe.id);

    // Conditionally show Edit button if user is the author
    fetch('../api/profile_handler.php').then(r => r.json()).then(data => {
        if (data.success && data.user.id_user == recipe.id_user) {
            const btnEdit = document.getElementById('btnEditResep');
            if (btnEdit) btnEdit.style.display = 'inline-block';
        }
    }).catch(e => console.error(e));

    // Catatan form
    const formCatatan = document.getElementById('form-catatan');
    if (formCatatan) {
        formCatatan.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btnSubmit = document.getElementById('btn-submit-catatan');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = 'Menyimpan...';

            const teksTextarea = document.getElementById('catatan-text');
            const audioInput   = document.getElementById('catatan-audio');

            const formData = new FormData();
            formData.append('id_resep', recipe.id);
            formData.append('teks_catatan', teksTextarea.value.trim());
            if (audioInput.files[0]) {
                formData.append('audio', audioInput.files[0]);
            }

            try {
                const res = await fetch('../api/catatan_masak.php', { method: 'POST', body: formData });
                const data = await res.json();

                if (data.status === 'success') {
                    teksTextarea.value = '';
                    audioInput.value = '';
                    loadCatatan(recipe.id);
                } else {
                    alert(data.message || 'Gagal menyimpan catatan.');
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi.');
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Simpan Catatan';
            }
        });
    }

    // Hapus resep
    const btnHapus = document.getElementById('btn-hapus-resep');
    if (btnHapus) {
        btnHapus.addEventListener('click', async () => {
            if (!confirm('Yakin ingin menghapus resep ini?')) return;
            try {
                const res = await fetch('../api/recipes.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: recipe.id })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    window.location.href = 'resep.html';
                } else {
                    alert(data.message);
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi.');
            }
        });
    }

    // Selesai Masak
    const btnSelesai = document.getElementById('btn-selesai-masak');
    if (btnSelesai) {
        btnSelesai.addEventListener('click', () => openSelesaiModal(recipe));
    }

    document.getElementById('close-selesai-modal')?.addEventListener('click', closeSelesaiModal);
    document.getElementById('modal-selesai-masak')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) closeSelesaiModal();
    });

    document.getElementById('btn-confirm-selesai')?.addEventListener('click', () => confirmSelesaiMasak(recipe.id));
});

// ============ BAHAN LIST ============
function renderBahanList(bahanArr) {
    const container = document.getElementById('detail-bahan-list');
    if (!container) return;

    if (!bahanArr || bahanArr.length === 0) {
        container.innerHTML = '<p style="color:var(--text-light);font-style:italic;">Belum ada daftar bahan terpisah. Lihat instruksi memasak untuk informasi bahan.</p>';
        return;
    }

    let html = '<ul class="bahan-checklist">';
    bahanArr.forEach(b => {
        const namaFinal = b.nama_bahan || b.nama_bahan_custom || '-';
        html += `<li><span class="bahan-check-icon">🥄</span><span class="bahan-check-name">${namaFinal}</span><span class="bahan-check-qty">${b.jumlah}</span></li>`;
    });
    html += '</ul>';
    container.innerHTML = html;
}

// ============ CATATAN ============
async function loadCatatan(idResep) {
    try {
        const res = await fetch(`../api/get_catatan.php?id_resep=${idResep}`);
        const data = await res.json();
        const container = document.getElementById('catatan-list');
        if (!container) return;

        if (!data.success || !data.data || data.data.length === 0) {
            container.innerHTML = '<div class="catatan-empty"><p>Belum ada catatan untuk resep ini.</p></div>';
            return;
        }

        let html = '';
        data.data.forEach(c => {
            html += `<div class="catatan-card">
                <div class="catatan-card-text">${c.teks_catatan || ''}</div>
                ${c.file_audio ? `<audio controls src="../${c.file_audio}" class="catatan-audio-player"></audio>` : ''}
            </div>`;
        });
        container.innerHTML = html;
    } catch (err) {
        console.error('Load catatan error:', err);
    }
}

// ============ SELESAI MASAK ============
function openSelesaiModal(recipe) {
    const container = document.getElementById('selesai-bahan-list');
    const modal = document.getElementById('modal-selesai-masak');
    if (!container || !modal) return;

    const bahanArr = recipe.bahan || [];

    if (bahanArr.length === 0) {
        container.innerHTML = '<p style="color:var(--text-light);">Resep ini belum memiliki daftar bahan terpisah. Tambahkan bahan ke resep terlebih dahulu untuk menggunakan fitur ini.</p>';
        document.getElementById('btn-confirm-selesai').style.display = 'none';
    } else {
        let html = '';
        bahanArr.forEach((b, i) => {
            const nama = b.nama_bahan || b.nama_bahan_custom || '-';
            html += `<div class="selesai-bahan-item">
                <label><input type="checkbox" class="selesai-check" data-index="${i}" data-id-bahan="${b.id_bahan || 0}" checked> ${nama}</label>
                <input type="number" class="selesai-qty" data-index="${i}" value="${parseFloat(b.jumlah) || 1}" min="0" step="0.1">
                <span class="selesai-unit">${b.satuan_terkecil || ''}</span>
            </div>`;
        });
        container.innerHTML = html;
        document.getElementById('btn-confirm-selesai').style.display = 'block';
    }

    modal.classList.add('active');
}

function closeSelesaiModal() {
    document.getElementById('modal-selesai-masak')?.classList.remove('active');
}

async function confirmSelesaiMasak(idResep) {
    const checks = document.querySelectorAll('.selesai-check:checked');
    if (checks.length === 0) {
        alert('Pilih minimal satu bahan yang digunakan.');
        return;
    }

    const bahanUsed = [];
    checks.forEach(check => {
        const idx = check.getAttribute('data-index');
        const idBahan = parseInt(check.getAttribute('data-id-bahan'));
        const qtyInput = document.querySelector(`.selesai-qty[data-index="${idx}"]`);
        const jumlah = qtyInput ? parseFloat(qtyInput.value) : 0;

        if (idBahan > 0 && jumlah > 0) {
            bahanUsed.push({ id_bahan: idBahan, jumlah: jumlah });
        }
    });

    if (bahanUsed.length === 0) {
        alert('Tidak ada bahan valid yang bisa diproses.');
        return;
    }

    const btn = document.getElementById('btn-confirm-selesai');
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    try {
        const res = await fetch('../api/selesai_masak.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_resep: idResep, bahan_used: bahanUsed })
        });
        const data = await res.json();

        if (data.success) {
            let msg = '✅ Selesai masak! Stok telah dikurangi.';
            if (data.bahan_kurang > 0) {
                msg += `\n\n📋 ${data.bahan_kurang} bahan telah ditambahkan ke daftar belanja karena stok tidak mencukupi.`;
            }
            alert(msg);
            closeSelesaiModal();
        } else {
            alert(data.message || 'Gagal memproses.');
        }
    } catch (err) {
        alert('Terjadi kesalahan koneksi.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Konfirmasi Selesai Masak';
    }
}

// ============ EDIT RESEP ============
function editResep() {
    const recipeData = sessionStorage.getItem('current_recipe');
    if (recipeData) {
        const recipe = JSON.parse(recipeData);
        window.location.href = `tambah_resep.html?edit_id=${recipe.id}`;
    }
}

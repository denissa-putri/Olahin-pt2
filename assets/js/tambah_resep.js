function addBahanRow() {
    const group = document.getElementById('bahan-inputs-group');
    const row = document.createElement('div');
    row.className = 'bahan-input-row';
    row.innerHTML = `
        <input type="text" class="bahan-nama-input" placeholder="Nama bahan (misal: Bawang Merah)" required>
        <input type="text" class="bahan-jumlah-input" placeholder="Jumlah (50 gr)">
        <input type="hidden" class="bahan-id-input" value="0">
        <button type="button" class="btn-remove-bahan" onclick="removeBahanRow(this)" title="Hapus">✕</button>
    `;
    group.appendChild(row);
}

function removeBahanRow(btn) {
    const group = document.getElementById('bahan-inputs-group');
    if (group.children.length > 1) {
        btn.closest('.bahan-input-row').remove();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-tambah-resep');
    if (!form) return;

    // Check if Edit Mode
    const urlParams = new URLSearchParams(window.location.search);
    const editId = urlParams.get('edit_id');
    if (editId) {
        document.querySelector('h1').textContent = 'Edit Resep';
        document.getElementById('btn-submit-resep').textContent = 'Perbarui Resep';
        
        const recipeData = sessionStorage.getItem('current_recipe');
        if (recipeData) {
            const recipe = JSON.parse(recipeData);
            if (recipe.id == editId) {
                document.getElementById('resep-title').value = recipe.title || '';
                document.getElementById('resep-instructions').value = recipe.instructions || '';
                
                if (recipe.bahan && recipe.bahan.length > 0) {
                    const group = document.getElementById('bahan-inputs-group');
                    group.innerHTML = '';
                    recipe.bahan.forEach(b => {
                        const row = document.createElement('div');
                        row.className = 'bahan-input-row';
                        const n = b.nama_bahan || b.nama_bahan_custom || '';
                        row.innerHTML = `
                            <input type="text" class="bahan-nama-input" placeholder="Nama bahan" value="${n}" required>
                            <input type="text" class="bahan-jumlah-input" placeholder="Jumlah" value="${b.jumlah || ''}">
                            <input type="hidden" class="bahan-id-input" value="${b.id_bahan || 0}">
                            <button type="button" class="btn-remove-bahan" onclick="removeBahanRow(this)" title="Hapus">✕</button>
                        `;
                        group.appendChild(row);
                    });
                }
            }
        }
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const title        = document.getElementById('resep-title').value.trim();
        const instructions = document.getElementById('resep-instructions').value.trim();
        const btnSubmit    = document.getElementById('btn-submit-resep');

        // Collect bahan
        const namaInputs   = document.querySelectorAll('.bahan-nama-input');
        const jumlahInputs = document.querySelectorAll('.bahan-jumlah-input');
        const bahan = [];

        namaInputs.forEach((input, i) => {
            const nama   = input.value.trim();
            const jumlah = jumlahInputs[i] ? jumlahInputs[i].value.trim() : '';
            const idInput = input.parentElement.querySelector('.bahan-id-input');
            const idBahan = idInput ? idInput.value : 0;
            if (nama) {
                bahan.push({ id_bahan: idBahan, nama_bahan: nama, jumlah: jumlah || '1' });
            }
        });

        if (!title || !instructions) {
            alert('Judul dan instruksi wajib diisi.');
            return;
        }

        if (bahan.length === 0) {
            alert('Tambahkan minimal satu bahan.');
            return;
        }

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        const payload = { title, instructions, bahan };
        if (editId) {
            payload.action = 'update';
            payload.id_resep = parseInt(editId);
        }

        try {
            const res = await fetch('../api/recipes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            if (data.status === 'success') {
                window.location.href = 'resep.html';
            } else {
                alert(data.message || 'Gagal menambahkan resep.');
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan Resep';
            }
        } catch (err) {
            alert('Terjadi kesalahan koneksi.');
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Simpan Resep';
        }
    });
});

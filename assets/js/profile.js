const API_URL = '../api/profile_handler.php';

async function loadProfile() {
    try {
        const res  = await fetch(API_URL);
        if (res.status === 401) { window.location.href = 'login.html'; return; }
        const data = await res.json();
        if (!data.success) return;

        const u = data.user;
        document.getElementById('prof-username').value    = u.username    || '';
        document.getElementById('prof-email').value       = u.email       || '';
        document.getElementById('prof-kategori').value    = u.kategori_mhs || '';
        document.getElementById('prof-hobi').value        = u.hobi        || '';
        document.getElementById('prof-deskripsi').value   = u.deskripsi   || '';

        const bannerName  = document.getElementById('banner-name');
        const bannerEmail = document.getElementById('banner-email');
        const bannerBadge = document.getElementById('banner-badge');
        if (bannerName)  bannerName.textContent  = u.username;
        if (bannerEmail) bannerEmail.textContent = u.email;
        if (bannerBadge) bannerBadge.textContent = u.role === 'admin' ? '👑 Admin' : '👤 User';

        const avatarEl = document.getElementById('avatar-display');
        if (avatarEl) {
            if (u.foto_profil && u.foto_profil !== 'default.png') {
                avatarEl.innerHTML = `<img src="../uploads/${u.foto_profil}" alt="Avatar">`;
            } else {
                avatarEl.textContent = u.username.charAt(0).toUpperCase();
            }
        }
    } catch (err) {
        console.error('Profile load error:', err);
    }
}

async function saveProfile(e) {
    e.preventDefault();
    const feedbackEl = document.getElementById('profile-feedback');
    const saveBtn    = document.getElementById('btn-save-profile');

    saveBtn.disabled    = true;
    saveBtn.textContent = 'Menyimpan...';

    const formData = new FormData();
    formData.append('username',     document.getElementById('prof-username').value.trim());
    formData.append('email',        document.getElementById('prof-email').value.trim());
    formData.append('kategori_mhs', document.getElementById('prof-kategori').value.trim());
    formData.append('hobi',         document.getElementById('prof-hobi').value.trim());
    formData.append('deskripsi',    document.getElementById('prof-deskripsi').value.trim());

    const fotoInput = document.getElementById('foto-input');
    if (fotoInput && fotoInput.files[0]) {
        formData.append('foto_profil', fotoInput.files[0]);
    }

    const deleteFlag = document.getElementById('delete-foto-flag');
    if (deleteFlag && deleteFlag.value === '1') {
        formData.append('delete_foto', '1');
    }

    try {
        const res  = await fetch(API_URL, { method: 'POST', body: formData });
        const data = await res.json();

        feedbackEl.className = 'profile-feedback ' + (data.success ? 'success' : 'error');
        feedbackEl.textContent = data.message;

        if (data.success) {
            loadProfile();
            if (deleteFlag) deleteFlag.value = '0';
        }
    } catch (err) {
        feedbackEl.className   = 'profile-feedback error';
        feedbackEl.textContent = 'Terjadi kesalahan.';
    } finally {
        saveBtn.disabled    = false;
        saveBtn.textContent = 'Simpan Perubahan';
    }
}

function triggerFotoUpload() {
    document.getElementById('foto-input').click();
}

function deleteFoto() {
    if (!confirm('Hapus foto profil?')) return;
    document.getElementById('delete-foto-flag').value = '1';
    const avatarEl = document.getElementById('avatar-display');
    if (avatarEl) {
        const name = document.getElementById('prof-username').value;
        avatarEl.textContent = name.charAt(0).toUpperCase();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadProfile();

    const form = document.getElementById('form-profile');
    if (form)  form.addEventListener('submit', saveProfile);

    const editAvatarBtn  = document.getElementById('btn-edit-avatar');
    if (editAvatarBtn)   editAvatarBtn.addEventListener('click', triggerFotoUpload);

    const deleteAvatarBtn= document.getElementById('btn-delete-avatar');
    if (deleteAvatarBtn) deleteAvatarBtn.addEventListener('click', deleteFoto);
});

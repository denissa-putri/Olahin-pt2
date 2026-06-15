const alertBox       = document.getElementById('alert-box');
const btnUserLogin   = document.getElementById('btn-user-login');
const btnAdminLogin  = document.getElementById('btn-admin-login');
const emailInput     = document.getElementById('email');
const passwordInput  = document.getElementById('password');

function showAlert(msg, type) {
    alertBox.textContent = msg;
    alertBox.className   = 'auth-alert ' + type;
}

btnUserLogin.addEventListener('click', async () => {
    const email    = emailInput.value.trim();
    const password = passwordInput.value.trim();

    if (!email || !password) {
        showAlert('Email dan password wajib diisi.', 'error');
        return;
    }

    btnUserLogin.disabled    = true;
    btnUserLogin.textContent = 'Memproses...';

    try {
        const res  = await fetch('../api/login.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ email, password })
        });
        const data = await res.json();

        if (data.success) {
            window.location.href = 'dashboard.html';
        } else {
            showAlert(data.message || 'Login gagal.', 'error');
        }
    } catch (err) {
        showAlert('Terjadi kesalahan koneksi.', 'error');
    } finally {
        btnUserLogin.disabled    = false;
        btnUserLogin.textContent = 'Masuk';
    }
});

btnAdminLogin.addEventListener('click', () => {
    const email    = emailInput.value.trim();
    const password = passwordInput.value.trim();

    if (!email || !password) {
        showAlert('Isi email & password admin terlebih dahulu.', 'error');
        return;
    }

    const form     = document.createElement('form');
    form.method    = 'POST';
    form.action    = '../api/login.php';

    const inEmail  = document.createElement('input');
    inEmail.type   = 'hidden';
    inEmail.name   = 'email';
    inEmail.value  = email;

    const inPass   = document.createElement('input');
    inPass.type    = 'hidden';
    inPass.name    = 'password';
    inPass.value   = password;

    const inRole   = document.createElement('input');
    inRole.type    = 'hidden';
    inRole.name    = 'check_role';
    inRole.value   = 'admin';

    form.appendChild(inEmail);
    form.appendChild(inPass);
    form.appendChild(inRole);
    document.body.appendChild(form);

    fetch('../api/login.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ email, password })
    }).then(r => r.json()).then(data => {
        if (data.success && data.user.role === 'admin') {
            window.location.href = 'admin_dashboard.html';
        } else if (data.success && data.user.role !== 'admin') {
            showAlert('Akun ini bukan Admin.', 'error');
        } else {
            showAlert(data.message || 'Login admin gagal.', 'error');
        }
    }).catch(() => {
        showAlert('Terjadi kesalahan koneksi.', 'error');
    });
});

const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('error')) {
    const errType = urlParams.get('error');
    if (errType === 'wrong_password') showAlert('Password salah.', 'error');
    if (errType === 'not_admin')      showAlert('Akun ini bukan Admin.', 'error');
    if (errType === 'failed')         showAlert('Login gagal.', 'error');
}

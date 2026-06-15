<?php
session_start();

// Enforce Admin Role Guard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Olah.in</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-light: #faf6ee;
            --sidebar-bg: #1e1e24;
            --sidebar-hover: #ff7f17;
            --primary-orange: #ff7f17;
            --primary-hover: #e0690d;
            --white: #ffffff;
            --border-radius: 16px;
            --text-dark: #2c2c2c;
            --text-muted: #666;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: var(--white);
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-orange);
            margin-bottom: 40px;
            letter-spacing: -0.5px;
            padding-left: 10px;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-grow: 1;
        }

        .menu-item {
            padding: 14px 20px;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .menu-item:hover, .menu-item.active {
            background-color: var(--sidebar-hover);
            color: var(--white);
        }

        .menu-item svg { width: 20px; height: 20px; }

        .menu-divider {
            height: 1px;
            background: rgba(255,255,255,0.1);
            margin: 10px 0;
        }

        .menu-section {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            padding: 8px 20px 4px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 20px;
        }

        .header h1 { font-size: 2rem; font-weight: 700; }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-info h3 { font-size: 1rem; color: var(--text-muted); margin-bottom: 8px; font-weight: 500; }
        .stat-info .stat-number { font-size: 2.2rem; font-weight: 800; color: var(--text-dark); }

        .stat-icon {
            background-color: #ffe8d6;
            color: var(--primary-orange);
            width: 60px; height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg { width: 28px; height: 28px; }

        /* Tab Panels */
        .tab-panel { display: none; animation: fadeIn 0.4s ease-in-out; }
        .tab-panel.active { display: block; }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        /* Search Bar */
        .admin-search-bar {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-search-bar input {
            padding: 10px 18px;
            border-radius: 30px;
            border: 1px solid #ddd;
            outline: none;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            background: #fafafa;
            min-width: 240px;
            transition: var(--transition);
        }

        .admin-search-bar input:focus {
            border-color: var(--primary-orange);
            background: #fff;
        }

        .btn-add {
            background-color: var(--primary-orange);
            color: var(--white);
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(255,127,23,0.2);
            transition: var(--transition);
        }

        .btn-add:hover { background-color: var(--primary-hover); }

        .table-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            border: 1px solid #f0eada;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .admin-table th, .admin-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f2edd8;
            font-size: 0.9rem;
        }

        .admin-table th {
            background-color: #faf7f0;
            font-weight: 700;
            color: var(--text-dark);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .admin-table tbody tr:hover { background-color: #fcfbf7; }

        .badge-role {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
        }

        .role-admin { background-color: #ffe5e5; color: #d32f2f; }
        .role-user { background-color: #e2f0d9; color: #388e3c; }

        .action-buttons { display: flex; gap: 8px; }

        .btn-action {
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            transition: var(--transition);
        }

        .btn-edit { color: #1976d2; }
        .btn-edit:hover { background-color: #e3f2fd; }
        .btn-delete { color: #d32f2f; }
        .btn-delete:hover { background-color: #ffebee; }

        /* Modal */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .modal {
            background: var(--white);
            border-radius: var(--border-radius);
            width: 100%; max-width: 500px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            animation: slideUp 0.3s ease-out;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h3 { font-size: 1.4rem; font-weight: 700; }

        .modal-close {
            background: none; border: none;
            font-size: 1.5rem; cursor: pointer; color: #888;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 18px;
            border-radius: 12px;
            border: 1px solid #ddd;
            outline: none;
            font-family: 'Outfit', sans-serif;
            background-color: #fafafa;
            transition: var(--transition);
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            background-color: #fff;
            border-color: var(--primary-orange);
        }

        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .modal-footer { display: flex; gap: 12px; margin-top: 28px; }

        .modal-btn {
            flex: 1; padding: 12px;
            border-radius: 30px; border: none; cursor: pointer;
            font-family: 'Outfit', sans-serif;
            font-weight: 600; font-size: 0.95rem;
        }

        .btn-modal-cancel { background-color: #f0f0f0; color: #333; }
        .btn-modal-submit { background-color: var(--primary-orange); color: var(--white); }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
        }

        .empty-state span { font-size: 48px; display: block; margin-bottom: 12px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="sidebar-brand">🥘 Olah.in Admin</h2>
        <ul class="sidebar-menu">
            <div class="menu-section">Dashboard</div>
            <li class="menu-item active" data-tab="tab-overview">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Ringkasan
            </li>

            <div class="menu-divider"></div>
            <div class="menu-section">User & Konten</div>
            <li class="menu-item" data-tab="tab-users">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kelola Pengguna
            </li>
            <li class="menu-item" data-tab="tab-news">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Kelola Berita
            </li>
            <li class="menu-item" data-tab="tab-catatan">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Kelola Catatan
            </li>

            <div class="menu-divider"></div>
            <div class="menu-section">Master Data</div>
            <li class="menu-item" data-tab="tab-bahan">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Master Bahan
            </li>
            <li class="menu-item" data-tab="tab-kategori">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                Kategori Bahan
            </li>
            <li class="menu-item" data-tab="tab-resep">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Kelola Resep
            </li>

            <div class="menu-divider" style="margin-top:auto;"></div>
            <li class="menu-item" onclick="window.location.href='dashboard.html'">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                Kembali ke Web
            </li>
            <li class="menu-item" id="logoutSidebarBtn">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="header">
            <h1 id="pageTitle">Admin Dashboard</h1>
            <div class="admin-profile">
                <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="badge-role role-admin">Admin</span>
            </div>
        </header>

        <!-- Tab 1: Overview -->
        <div id="tab-overview" class="tab-panel active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info"><h3>Total Pengguna</h3><div class="stat-number" id="statsUsers">0</div></div>
                    <div class="stat-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info"><h3>Berita Aktif</h3><div class="stat-number" id="statsNews">0</div></div>
                    <div class="stat-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg></div>
                </div>
                <div class="stat-card">
                    <div class="stat-info"><h3>Anggaran Aktif</h3><div class="stat-number" id="statsBudgets">0</div></div>
                    <div class="stat-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Users -->
        <div id="tab-users" class="tab-panel">
            <div class="section-header">
                <h2>Kelola Akun Pengguna</h2>
                <button class="btn-add" onclick="openUserModal()">+ Tambah Pengguna</button>
            </div>
            <div class="table-card">
                <table class="admin-table"><thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Kategori</th><th>Hobi</th><th>Aksi</th></tr></thead>
                <tbody id="usersTableBody"></tbody></table>
            </div>
        </div>

        <!-- Tab 3: News -->
        <div id="tab-news" class="tab-panel">
            <div class="section-header">
                <h2>Kelola Berita & Artikel</h2>
                <button class="btn-add" onclick="openNewsModal()">+ Tambah Berita</button>
            </div>
            <div class="table-card">
                <table class="admin-table"><thead><tr><th>Gambar</th><th>Judul</th><th>Link</th><th>Views</th><th>Aksi</th></tr></thead>
                <tbody id="newsTableBody"></tbody></table>
            </div>
        </div>

        <!-- Tab 4: Catatan Masak -->
        <div id="tab-catatan" class="tab-panel">
            <div class="section-header">
                <h2>Kelola Catatan Masak</h2>
                <button class="btn-add" onclick="openCatatanModal()">+ Tambah Catatan</button>
            </div>
            <div class="table-card">
                <table class="admin-table"><thead><tr><th>User</th><th>Resep</th><th>Catatan</th><th>Audio</th><th>Aksi</th></tr></thead>
                <tbody id="catatanTableBody"></tbody></table>
            </div>
        </div>

        <!-- Tab 5: Master Bahan -->
        <div id="tab-bahan" class="tab-panel">
            <div class="section-header">
                <h2>Master Bahan</h2>
                <div class="admin-search-bar">
                    <input type="text" id="searchBahan" placeholder="🔍 Cari bahan...">
                    <button class="btn-add" onclick="openBahanModal()">+ Tambah Bahan</button>
                </div>
            </div>
            <div class="table-card">
                <table class="admin-table"><thead><tr><th>No</th><th>Nama Bahan</th><th>Kategori</th><th>Satuan</th><th>Harga Estimasi</th><th>Aksi</th></tr></thead>
                <tbody id="bahanTableBody"></tbody></table>
            </div>
        </div>

        <!-- Tab 7: Kelola Resep -->
        <div id="tab-resep" class="tab-panel">
            <div class="section-header">
                <h2>Kelola Resep</h2>
                <div class="admin-search-bar">
                    <button class="btn-add" onclick="openResepModal()">+ Tambah Resep</button>
                </div>
            </div>
            <div class="table-card">
                <table class="admin-table">
                    <thead><tr><th>No</th><th>Judul Resep</th><th>Pembuat</th><th>Porsi</th><th>Waktu</th><th>Aksi</th></tr></thead>
                    <tbody id="resepTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Tab 6: Kategori Bahan -->
        <div id="tab-kategori" class="tab-panel">
            <div class="section-header">
                <h2>Kategori Bahan</h2>
                <button class="btn-add" onclick="openKategoriModal()">+ Tambah Kategori</button>
            </div>
            <div class="table-card" style="max-width:600px;">
                <table class="admin-table"><thead><tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr></thead>
                <tbody id="kategoriTableBody"></tbody></table>
            </div>
        </div>
    </main>

    <!-- User Modal -->
    <div class="modal-overlay" id="userModal">
        <div class="modal">
            <div class="modal-header"><h3 id="userModalTitle">Tambah Pengguna</h3><button class="modal-close" onclick="closeUserModal()">&times;</button></div>
            <form id="userForm">
                <input type="hidden" id="userIdField">
                <div class="form-group"><label>Username</label><input type="text" id="userUsername" required></div>
                <div class="form-group"><label>Email</label><input type="email" id="userEmail" required></div>
                <div class="form-row-2">
                    <div class="form-group"><label>Role</label><select id="userRole"><option value="user">User</option><option value="admin">Admin</option></select></div>
                    <div class="form-group"><label>Kategori Mahasiswa</label><select id="userCategory"><option value="">-- Tanpa Kategori --</option><option value="mahasiswa hemat">Mahasiswa Hemat</option><option value="mahasiswa pemula">Mahasiswa Pemula</option><option value="mahasiswa yang tidak mau ribet">Tidak Mau Ribet</option></select></div>
                </div>
                <div class="form-group"><label>Hobi</label><input type="text" id="userHobby" placeholder="Contoh: Game, Masak"></div>
                <div class="form-group"><label>Password (kosongkan jika tidak diubah)</label><input type="password" id="userPassword"></div>
                <div class="modal-footer"><button type="button" class="modal-btn btn-modal-cancel" onclick="closeUserModal()">Batal</button><button type="submit" class="modal-btn btn-modal-submit">Simpan</button></div>
            </form>
        </div>
    </div>

    <!-- News Modal -->
    <div class="modal-overlay" id="newsModal">
        <div class="modal">
            <div class="modal-header"><h3 id="newsModalTitle">Tambah Berita</h3><button class="modal-close" onclick="closeNewsModal()">&times;</button></div>
            <form id="newsForm">
                <input type="hidden" id="newsIdField">
                <div class="form-group"><label>Judul Berita</label><input type="text" id="newsTitle" required></div>
                <div class="form-group"><label>URL Gambar</label><input type="text" id="newsImage" placeholder="https://unsplash.com/..."></div>
                <div class="form-row-2">
                    <div class="form-group"><label>Link Tujuan</label><input type="text" id="newsLink" value="#" required></div>
                    <div class="form-group"><label>Views</label><input type="number" id="newsViews" value="0" min="0"></div>
                </div>
                <div class="modal-footer"><button type="button" class="modal-btn btn-modal-cancel" onclick="closeNewsModal()">Batal</button><button type="submit" class="modal-btn btn-modal-submit">Simpan</button></div>
            </form>
        </div>
    </div>

    <!-- Bahan Modal -->
    <div class="modal-overlay" id="bahanModal">
        <div class="modal">
            <div class="modal-header"><h3 id="bahanModalTitle">Tambah Bahan</h3><button class="modal-close" onclick="closeBahanModal()">&times;</button></div>
            <form id="bahanForm">
                <input type="hidden" id="bahanIdField">
                <div class="form-group"><label>Nama Bahan</label><input type="text" id="bahanNama" required></div>
                <div class="form-group"><label>Kategori</label><select id="bahanKat" required><option value="">Memuat...</option></select></div>
                <div class="form-row-2">
                    <div class="form-group"><label>Satuan Terkecil</label><input type="text" id="bahanSatuan" placeholder="gram, ml, butir" required></div>
                    <div class="form-group"><label>Harga Estimasi (Rp)</label><input type="number" id="bahanHarga" min="0" required></div>
                </div>
                <div class="modal-footer"><button type="button" class="modal-btn btn-modal-cancel" onclick="closeBahanModal()">Batal</button><button type="submit" class="modal-btn btn-modal-submit">Simpan</button></div>
            </form>
        </div>
    </div>

    <!-- Resep Modal -->
    <div class="modal-overlay" id="resepModal">
        <div class="modal" style="max-width: 650px; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header"><h3 id="resepModalTitle">Tambah Resep</h3><button class="modal-close" onclick="closeResepModal()">&times;</button></div>
            <form id="resepForm">
                <input type="hidden" id="resepIdField">
                <div class="form-group"><label>Judul Resep</label><input type="text" id="resepJudul" required></div>
                <div class="form-row-2">
                    <div class="form-group"><label>Porsi</label><input type="number" id="resepPorsi" min="1" required></div>
                    <div class="form-group"><label>Waktu Memasak (Menit)</label><input type="number" id="resepWaktu" min="1" required></div>
                </div>
                
                <div class="form-group">
                    <label>Bahan-bahan <button type="button" onclick="addBahanRow()" style="background:var(--primary-orange);color:white;border:none;padding:4px 8px;border-radius:6px;cursor:pointer;font-size:0.8rem;margin-left:8px;">+ Tambah Bahan</button></label>
                    <div id="resepBahanContainer" style="display:flex;flex-direction:column;gap:8px;background:#f9f9f9;padding:12px;border-radius:8px;border:1px solid #eee;">
                        <!-- dynamic rows -->
                    </div>
                </div>

                <div class="form-group"><label>Langkah-langkah / Instruksi</label><textarea id="resepInstruksi" rows="6" required></textarea></div>

                <div class="modal-footer"><button type="button" class="modal-btn btn-modal-cancel" onclick="closeResepModal()">Batal</button><button type="submit" class="modal-btn btn-modal-submit">Simpan</button></div>
            </form>
        </div>
    </div>

    <!-- Catatan Modal -->
    <div class="modal-overlay" id="catatanModal">
        <div class="modal">
            <div class="modal-header"><h3 id="catatanModalTitle">Tambah Catatan</h3><button class="modal-close" onclick="closeCatatanModal()">&times;</button></div>
            <form id="catatanForm">
                <input type="hidden" id="catatanIdField">
                <div class="form-row-2">
                    <div class="form-group"><label>User</label><select id="catatanUser" required><option value="">Pilih User</option></select></div>
                    <div class="form-group"><label>Resep</label><select id="catatanResep" required><option value="">Pilih Resep</option></select></div>
                </div>
                <div class="form-group"><label>Teks Catatan</label><textarea id="catatanTeks" rows="4" required></textarea></div>
                <div class="form-group"><label>Link File Audio (Opsional)</label><input type="text" id="catatanAudio" placeholder="https://..."></div>
                <div class="modal-footer"><button type="button" class="modal-btn btn-modal-cancel" onclick="closeCatatanModal()">Batal</button><button type="submit" class="modal-btn btn-modal-submit">Simpan</button></div>
            </form>
        </div>
    </div>

    <!-- Kategori Modal -->
    <div class="modal-overlay" id="kategoriModal">
        <div class="modal">
            <div class="modal-header"><h3 id="kategoriModalTitle">Tambah Kategori</h3><button class="modal-close" onclick="closeKategoriModal()">&times;</button></div>
            <form id="kategoriForm">
                <input type="hidden" id="kategoriIdField">
                <div class="form-group"><label>Nama Kategori</label><input type="text" id="kategoriNama" required></div>
                <div class="modal-footer"><button type="button" class="modal-btn btn-modal-cancel" onclick="closeKategoriModal()">Batal</button><button type="submit" class="modal-btn btn-modal-submit">Simpan</button></div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Sidebar tab toggler
        const menuItems = document.querySelectorAll('.menu-item[data-tab]');
        const tabPanels = document.querySelectorAll('.tab-panel');
        const pageTitle = document.getElementById('pageTitle');
        const titles = { 'tab-overview':'Admin Dashboard', 'tab-users':'Kelola Pengguna', 'tab-news':'Kelola Berita', 'tab-catatan':'Kelola Catatan', 'tab-bahan':'Master Bahan', 'tab-kategori':'Kategori Bahan', 'tab-resep':'Kelola Resep' };
        const loaders = { 'tab-overview':loadStats, 'tab-users':loadUsers, 'tab-news':loadNews, 'tab-catatan':loadCatatan, 'tab-bahan':loadBahan, 'tab-kategori':loadKategori, 'tab-resep':loadResep };

        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                menuItems.forEach(i => i.classList.remove('active'));
                tabPanels.forEach(p => p.classList.remove('active'));
                item.classList.add('active');
                const t = item.getAttribute('data-tab');
                document.getElementById(t).classList.add('active');
                pageTitle.textContent = titles[t] || 'Admin';
                if (loaders[t]) loaders[t]();
            });
        });

        loadStats();

        document.getElementById('logoutSidebarBtn').addEventListener('click', async () => {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                await fetch('api/logout.php', { method: 'POST' });
                window.location.href = 'login.html';
            }
        });

        // Search bahan
        document.getElementById('searchBahan').addEventListener('input', (e) => {
            renderBahanTable(e.target.value);
        });
    });

    // ============ STATS ============
    async function loadStats() {
        try {
            const r = await fetch('api/admin_stats.php');
            const d = await r.json();
            if (d.success) {
                document.getElementById('statsUsers').textContent = d.stats.users;
                document.getElementById('statsNews').textContent = d.stats.news;
                document.getElementById('statsBudgets').textContent = d.stats.budgets;
            }
        } catch(e) { console.error(e); }
    }

    // ============ USERS ============
    let allUsers = [];
    async function loadUsers() {
        try {
            const r = await fetch('api/admin_users.php');
            const d = await r.json();
            if (d.success) {
                allUsers = d.users;
                const tb = document.getElementById('usersTableBody');
                tb.innerHTML = '';
                d.users.forEach(u => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${u.id_user}</td><td><strong>${u.username}</strong></td><td>${u.email}</td><td><span class="badge-role role-${u.role}">${u.role}</span></td><td>${u.kategori_mhs||'-'}</td><td>${u.hobi||'-'}</td><td class="action-buttons"><button class="btn-action btn-edit" onclick="editUser(${JSON.stringify(u).replace(/"/g,'&quot;')})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="btn-action btn-delete" onclick="deleteUser(${u.id_user})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>`;
                    tb.appendChild(tr);
                });
            }
        } catch(e) { console.error(e); }
    }

    function openUserModal() { document.getElementById('userModalTitle').textContent='Tambah Pengguna'; document.getElementById('userIdField').value='0'; document.getElementById('userUsername').value=''; document.getElementById('userEmail').value=''; document.getElementById('userRole').value='user'; document.getElementById('userCategory').value=''; document.getElementById('userHobby').value=''; document.getElementById('userPassword').value=''; document.getElementById('userPassword').required=true; document.getElementById('userModal').style.display='flex'; }
    function editUser(u) { document.getElementById('userModalTitle').textContent='Ubah Pengguna'; document.getElementById('userIdField').value=u.id_user; document.getElementById('userUsername').value=u.username; document.getElementById('userEmail').value=u.email; document.getElementById('userRole').value=u.role; document.getElementById('userCategory').value=u.kategori_mhs||''; document.getElementById('userHobby').value=u.hobi||''; document.getElementById('userPassword').value=''; document.getElementById('userPassword').required=false; document.getElementById('userModal').style.display='flex'; }
    function closeUserModal() { document.getElementById('userModal').style.display='none'; }

    document.getElementById('userForm').addEventListener('submit', async(e) => {
        e.preventDefault();
        const p = { action:'save_user', id_user:parseInt(document.getElementById('userIdField').value), username:document.getElementById('userUsername').value.trim(), email:document.getElementById('userEmail').value.trim(), role:document.getElementById('userRole').value, kategori_mhs:document.getElementById('userCategory').value, hobi:document.getElementById('userHobby').value.trim(), password:document.getElementById('userPassword').value };
        try {
            const r = await fetch('api/admin_users.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(p) });
            const d = await r.json();
            if (d.success) { closeUserModal(); loadUsers(); } else alert(d.message);
        } catch(e) { alert('Gagal menyimpan.'); }
    });

    async function deleteUser(id) {
        if (!confirm('Hapus pengguna ini?')) return;
        try {
            const r = await fetch('api/admin_users.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete_user',id_user:id}) });
            const d = await r.json();
            if (d.success) loadUsers(); else alert(d.message);
        } catch(e) { console.error(e); }
    }

    // ============ NEWS ============
    async function loadNews() {
        try {
            const r = await fetch('api/admin_news.php');
            const d = await r.json();
            if (d.success) {
                const tb = document.getElementById('newsTableBody');
                tb.innerHTML = '';
                d.news.forEach(n => {
                    const tr = document.createElement('tr');
                    const img = n.gambar_url ? `<img src="${n.gambar_url}" style="width:70px;height:45px;object-fit:cover;border-radius:6px;">` : '-';
                    tr.innerHTML = `<td>${img}</td><td><strong>${n.judul}</strong></td><td><a href="${n.link_tujuan}" target="_blank" style="color:#1976d2;">${n.link_tujuan}</a></td><td>${n.views}</td><td class="action-buttons"><button class="btn-action btn-edit" onclick="editNews(${JSON.stringify(n).replace(/"/g,'&quot;')})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="btn-action btn-delete" onclick="deleteNews(${n.id_berita})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>`;
                    tb.appendChild(tr);
                });
            }
        } catch(e) { console.error(e); }
    }

    function openNewsModal() { document.getElementById('newsModalTitle').textContent='Tambah Berita'; document.getElementById('newsIdField').value='0'; document.getElementById('newsTitle').value=''; document.getElementById('newsImage').value=''; document.getElementById('newsLink').value='#'; document.getElementById('newsViews').value='0'; document.getElementById('newsModal').style.display='flex'; }
    function editNews(n) { document.getElementById('newsModalTitle').textContent='Ubah Berita'; document.getElementById('newsIdField').value=n.id_berita; document.getElementById('newsTitle').value=n.judul; document.getElementById('newsImage').value=n.gambar_url||''; document.getElementById('newsLink').value=n.link_tujuan; document.getElementById('newsViews').value=n.views; document.getElementById('newsModal').style.display='flex'; }
    function closeNewsModal() { document.getElementById('newsModal').style.display='none'; }

    document.getElementById('newsForm').addEventListener('submit', async(e) => {
        e.preventDefault();
        const p = { action:'save_news', id_berita:parseInt(document.getElementById('newsIdField').value), judul:document.getElementById('newsTitle').value.trim(), gambar_url:document.getElementById('newsImage').value.trim(), link_tujuan:document.getElementById('newsLink').value.trim(), views:parseInt(document.getElementById('newsViews').value) };
        try {
            const r = await fetch('api/admin_news.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(p) });
            const d = await r.json();
            if (d.success) { closeNewsModal(); loadNews(); } else alert(d.message);
        } catch(e) { alert('Gagal menyimpan.'); }
    });

    async function deleteNews(id) {
        if (!confirm('Hapus berita ini?')) return;
        try {
            const r = await fetch('api/admin_news.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete_news',id_berita:id}) });
            const d = await r.json();
            if (d.success) loadNews(); else alert(d.message);
        } catch(e) { console.error(e); }
    }

    // ============ CATATAN ============
    let allCatatan = [];
    async function loadCatatan() {
        if (!allUsers || allUsers.length === 0) await loadUsers(); // preload users if needed
        if (allResep.length === 0) await loadResep(); // preload resep if needed
        try {
            const r = await fetch('api/admin_catatan.php');
            const d = await r.json();
            if (d.success) {
                allCatatan = d.data;
                const tb = document.getElementById('catatanTableBody');
                tb.innerHTML = '';
                if (allCatatan.length === 0) { tb.innerHTML = '<tr><td colspan="5" class="empty-state"><span>📝</span>Belum ada catatan masak.</td></tr>'; return; }
                allCatatan.forEach(c => {
                    const tr = document.createElement('tr');
                    const audio = c.file_audio ? `<a href="${c.file_audio}" target="_blank" style="color:#1976d2;">🎵 Play</a>` : '-';
                    tr.innerHTML = `<td><strong>${c.username||'Unknown'}</strong></td><td>${c.judul_resep||'-'}</td><td style="max-width:300px;">${c.teks_catatan||'-'}</td><td>${audio}</td><td class="action-buttons"><button class="btn-action btn-edit" onclick="editCatatan(${c.id_catatan})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="btn-action btn-delete" onclick="deleteCatatan(${c.id_catatan})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>`;
                    tb.appendChild(tr);
                });
            }
        } catch(e) { console.error(e); }
    }

    function populateCatatanSelects() {
        const selU = document.getElementById('catatanUser');
        const selR = document.getElementById('catatanResep');
        selU.innerHTML = '<option value="">Pilih User</option>' + (allUsers || []).map(u => `<option value="${u.id_user}">${u.username}</option>`).join('');
        selR.innerHTML = '<option value="">Pilih Resep</option>' + allResep.map(r => `<option value="${r.id_resep}">${r.judul_resep}</option>`).join('');
    }

    function openCatatanModal() {
        populateCatatanSelects();
        document.getElementById('catatanModalTitle').textContent = 'Tambah Catatan';
        document.getElementById('catatanIdField').value = '0';
        document.getElementById('catatanUser').value = '';
        document.getElementById('catatanResep').value = '';
        document.getElementById('catatanTeks').value = '';
        document.getElementById('catatanAudio').value = '';
        document.getElementById('catatanModal').style.display = 'flex';
    }

    function editCatatan(id) {
        const c = allCatatan.find(x => x.id_catatan == id);
        if(!c) return;
        populateCatatanSelects();
        document.getElementById('catatanModalTitle').textContent = 'Ubah Catatan';
        document.getElementById('catatanIdField').value = c.id_catatan;
        document.getElementById('catatanUser').value = c.id_user;
        document.getElementById('catatanResep').value = c.id_resep;
        document.getElementById('catatanTeks').value = c.teks_catatan;
        document.getElementById('catatanAudio').value = c.file_audio || '';
        document.getElementById('catatanModal').style.display = 'flex';
    }

    function closeCatatanModal() { document.getElementById('catatanModal').style.display = 'none'; }

    document.getElementById('catatanForm').addEventListener('submit', async(e) => {
        e.preventDefault();
        const id = parseInt(document.getElementById('catatanIdField').value);
        const p = {
            action: id > 0 ? 'update' : 'create',
            id_user: document.getElementById('catatanUser').value,
            id_resep: document.getElementById('catatanResep').value,
            teks_catatan: document.getElementById('catatanTeks').value.trim(),
            file_audio: document.getElementById('catatanAudio').value.trim()
        };
        if(id > 0) p.id_catatan = id;
        try {
            const r = await fetch('api/admin_catatan.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(p) });
            const d = await r.json();
            if (d.success) { closeCatatanModal(); loadCatatan(); } else alert(d.message);
        } catch(e) { alert('Gagal.'); }
    });

    async function deleteCatatan(id) {
        if (!confirm('Hapus catatan ini?')) return;
        try {
            const r = await fetch('api/admin_catatan.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete',id_catatan:id}) });
            const d = await r.json();
            if (d.success) loadCatatan(); else alert(d.message);
        } catch(e) { console.error(e); }
    }

    // ============ BAHAN ============
    let allBahan = [];
    let allKategori = [];

    async function loadKategoriList() {
        try {
            const r = await fetch('api/admin_kategori_bahan.php');
            const d = await r.json();
            if (d.success) {
                allKategori = d.data;
                const opts = '<option value="">Pilih Kategori</option>' + d.data.map(k => `<option value="${k.id_kategori}">${k.nama_kategori}</option>`).join('');
                document.getElementById('bahanKat').innerHTML = opts;
            }
        } catch(e) { console.error(e); }
    }

    async function loadBahan() {
        await loadKategoriList();
        try {
            const r = await fetch('api/admin_kelola_bahan.php');
            const d = await r.json();
            if (d.success) { allBahan = d.data; renderBahanTable(); }
        } catch(e) { console.error(e); }
    }

    function renderBahanTable(filter='') {
        const tb = document.getElementById('bahanTableBody');
        tb.innerHTML = '';
        const filtered = allBahan.filter(b => b.nama_bahan.toLowerCase().includes(filter.toLowerCase()));
        if (filtered.length === 0) { tb.innerHTML = '<tr><td colspan="6" class="empty-state"><span>🥑</span>Tidak ada data bahan.</td></tr>'; return; }
        filtered.forEach((b,i) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${i+1}</td><td><strong>${b.nama_bahan}</strong></td><td><span style="background:#FFF3E0;color:#FF7F17;padding:4px 12px;border-radius:20px;font-size:0.8rem;font-weight:700;">${b.nama_kategori||'-'}</span></td><td>${b.satuan_terkecil}</td><td style="font-weight:700;">Rp ${parseInt(b.harga_estimasi).toLocaleString('id-ID')}</td><td class="action-buttons"><button class="btn-action btn-edit" onclick="editBahan(${b.id_bahan})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="btn-action btn-delete" onclick="deleteBahan(${b.id_bahan})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>`;
            tb.appendChild(tr);
        });
    }

    function openBahanModal() { document.getElementById('bahanModalTitle').textContent='Tambah Bahan'; document.getElementById('bahanIdField').value='0'; document.getElementById('bahanNama').value=''; document.getElementById('bahanKat').value=''; document.getElementById('bahanSatuan').value=''; document.getElementById('bahanHarga').value=''; document.getElementById('bahanModal').style.display='flex'; }
    function editBahan(id) {
        const b = allBahan.find(x=>x.id_bahan==id);
        if(!b) return;
        document.getElementById('bahanModalTitle').textContent='Ubah Bahan';
        document.getElementById('bahanIdField').value=b.id_bahan;
        document.getElementById('bahanNama').value=b.nama_bahan;
        document.getElementById('bahanKat').value=b.id_kategori;
        document.getElementById('bahanSatuan').value=b.satuan_terkecil;
        document.getElementById('bahanHarga').value=b.harga_estimasi;
        document.getElementById('bahanModal').style.display='flex';
    }
    function closeBahanModal() { document.getElementById('bahanModal').style.display='none'; }

    document.getElementById('bahanForm').addEventListener('submit', async(e) => {
        e.preventDefault();
        const id = parseInt(document.getElementById('bahanIdField').value);
        const p = { action: id>0?'update':'create', nama_bahan:document.getElementById('bahanNama').value.trim(), id_kategori:document.getElementById('bahanKat').value, satuan_terkecil:document.getElementById('bahanSatuan').value.trim(), harga_estimasi:document.getElementById('bahanHarga').value };
        if(id>0) p.id_bahan = id;
        try {
            const r = await fetch('api/admin_kelola_bahan.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(p) });
            const d = await r.json();
            if (d.success) { closeBahanModal(); loadBahan(); } else alert(d.message);
        } catch(e) { alert('Gagal.'); }
    });

    async function deleteBahan(id) {
        if(!confirm('Hapus bahan ini?')) return;
        try {
            const r = await fetch('api/admin_kelola_bahan.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete',id_bahan:id}) });
            const d = await r.json();
            if(d.success) loadBahan(); else alert(d.message);
        } catch(e) { console.error(e); }
    }

    // ============ RESEP ============
    let allResep = [];
    async function loadResep() {
        if (allBahan.length === 0) await loadBahan(); // ensure bahan loaded
        try {
            const r = await fetch('api/admin_resep.php');
            const d = await r.json();
            if (d.status === 'success') {
                allResep = d.data;
                const tb = document.getElementById('resepTableBody');
                tb.innerHTML = '';
                if (allResep.length === 0) { tb.innerHTML = '<tr><td colspan="6" class="empty-state"><span>🥘</span>Belum ada resep.</td></tr>'; return; }
                allResep.forEach((item, i) => {
                    const author = item.username ? item.username : '<span style="color:#ff7f17; font-weight:bold;">Admin (Sistem)</span>';
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${i+1}</td><td><strong>${item.judul_resep}</strong></td><td>${author}</td><td>${item.porsi||'-'}</td><td>${item.waktu_memasak||'-'} Menit</td><td class="action-buttons"><button class="btn-action btn-edit" onclick="editResep(${item.id_resep})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="btn-action btn-delete" onclick="deleteResepAdmin(${item.id_resep})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>`;
                    tb.appendChild(tr);
                });
            }
        } catch(e) { console.error(e); }
    }

    function addBahanRow(id_bahan='', jumlah='', satuan='') {
        const c = document.getElementById('resepBahanContainer');
        const row = document.createElement('div');
        row.style.display = 'flex'; row.style.gap = '8px'; row.className = 'bahan-row';
        const opts = '<option value="">Pilih Bahan</option>' + allBahan.map(b => `<option value="${b.id_bahan}" ${b.id_bahan==id_bahan?'selected':''}>${b.nama_bahan}</option>`).join('');
        row.innerHTML = `
            <select class="bahan-id" style="flex:2;padding:8px;border-radius:6px;border:1px solid #ddd;" required>${opts}</select>
            <input type="number" step="0.01" class="bahan-qty" placeholder="Jml" value="${jumlah}" style="flex:1;padding:8px;border-radius:6px;border:1px solid #ddd;" required>
            <input type="text" class="bahan-sat" placeholder="Satuan" value="${satuan}" style="flex:1;padding:8px;border-radius:6px;border:1px solid #ddd;" required>
            <button type="button" onclick="this.parentElement.remove()" style="background:#fee2e2;color:#ef4444;border:none;border-radius:6px;padding:0 12px;cursor:pointer;">X</button>
        `;
        c.appendChild(row);
    }

    function openResepModal() { 
        document.getElementById('resepModalTitle').textContent='Tambah Resep'; 
        document.getElementById('resepIdField').value='0'; 
        document.getElementById('resepJudul').value=''; 
        document.getElementById('resepPorsi').value=''; 
        document.getElementById('resepWaktu').value=''; 
        document.getElementById('resepInstruksi').value=''; 
        document.getElementById('resepBahanContainer').innerHTML=''; 
        addBahanRow();
        document.getElementById('resepModal').style.display='flex'; 
    }
    
    function editResep(id) {
        const r = allResep.find(x => x.id_resep == id);
        if(!r) return;
        document.getElementById('resepModalTitle').textContent='Ubah Resep'; 
        document.getElementById('resepIdField').value=r.id_resep; 
        document.getElementById('resepJudul').value=r.judul_resep; 
        document.getElementById('resepPorsi').value=r.porsi; 
        document.getElementById('resepWaktu').value=r.waktu_memasak; 
        document.getElementById('resepInstruksi').value=r.instruksi_masak; 
        document.getElementById('resepBahanContainer').innerHTML=''; 
        if (r.bahan && r.bahan.length > 0) {
            r.bahan.forEach(b => addBahanRow(b.id_bahan, b.jumlah_kebutuhan, b.satuan));
        } else {
            addBahanRow();
        }
        document.getElementById('resepModal').style.display='flex'; 
    }
    
    function closeResepModal() { document.getElementById('resepModal').style.display='none'; }

    document.getElementById('resepForm').addEventListener('submit', async(e) => {
        e.preventDefault();
        const rows = document.querySelectorAll('.bahan-row');
        let bahan_list = [];
        rows.forEach(r => {
            bahan_list.push({
                id_bahan: r.querySelector('.bahan-id').value,
                jumlah: r.querySelector('.bahan-qty').value,
                satuan: r.querySelector('.bahan-sat').value
            });
        });

        const id = parseInt(document.getElementById('resepIdField').value);
        const p = { 
            action: id>0 ? 'update' : 'create', 
            judul_resep: document.getElementById('resepJudul').value.trim(), 
            porsi: document.getElementById('resepPorsi').value, 
            waktu_memasak: document.getElementById('resepWaktu').value,
            instruksi_masak: document.getElementById('resepInstruksi').value.trim(),
            bahan_list: bahan_list
        };
        if(id>0) p.id_resep = id;
        try {
            const res = await fetch('api/admin_resep.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(p) });
            const d = await res.json();
            if (d.status === 'success') { closeResepModal(); loadResep(); } else alert(d.message);
        } catch(e) { alert('Gagal.'); }
    });

    async function deleteResepAdmin(id) {
        if(!confirm('Hapus resep ini?')) return;
        try {
            const r = await fetch('api/admin_resep.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete',id_resep:id}) });
            const d = await r.json();
            if(d.status === 'success') loadResep(); else alert(d.message);
        } catch(e) { console.error(e); }
    }

    // ============ KATEGORI ============
    async function loadKategori() {
        try {
            const r = await fetch('api/admin_kategori_bahan.php');
            const d = await r.json();
            if (d.success) {
                const tb = document.getElementById('kategoriTableBody');
                tb.innerHTML = '';
                if (d.data.length === 0) { tb.innerHTML = '<tr><td colspan="3" class="empty-state"><span>📂</span>Belum ada kategori.</td></tr>'; return; }
                d.data.forEach(k => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${k.id_kategori}</td><td><strong>${k.nama_kategori}</strong></td><td class="action-buttons"><button class="btn-action btn-edit" onclick="editKategori(${k.id_kategori},'${k.nama_kategori.replace(/'/g,"\\'")}')"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button><button class="btn-action btn-delete" onclick="deleteKategori(${k.id_kategori})"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>`;
                    tb.appendChild(tr);
                });
            }
        } catch(e) { console.error(e); }
    }

    function openKategoriModal() { document.getElementById('kategoriModalTitle').textContent='Tambah Kategori'; document.getElementById('kategoriIdField').value=''; document.getElementById('kategoriNama').value=''; document.getElementById('kategoriModal').style.display='flex'; }
    function editKategori(id,nama) { document.getElementById('kategoriModalTitle').textContent='Ubah Kategori'; document.getElementById('kategoriIdField').value=id; document.getElementById('kategoriNama').value=nama; document.getElementById('kategoriModal').style.display='flex'; }
    function closeKategoriModal() { document.getElementById('kategoriModal').style.display='none'; }

    document.getElementById('kategoriForm').addEventListener('submit', async(e) => {
        e.preventDefault();
        const id = document.getElementById('kategoriIdField').value;
        const p = { action:id?'update':'create', nama_kategori:document.getElementById('kategoriNama').value.trim() };
        if(id) p.id_kategori = id;
        try {
            const r = await fetch('api/admin_kategori_bahan.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(p) });
            const d = await r.json();
            if(d.success) { closeKategoriModal(); loadKategori(); } else alert(d.message);
        } catch(e) { alert('Gagal.'); }
    });

    async function deleteKategori(id) {
        if(!confirm('Hapus kategori ini?')) return;
        try {
            const r = await fetch('api/admin_kategori_bahan.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'delete',id_kategori:id}) });
            const d = await r.json();
            if(d.success) loadKategori(); else alert(d.message);
        } catch(e) { console.error(e); }
    }
    </script>
</body>
</html>

<?php
// deteksi halaman aktif
$halaman = basename($_SERVER['PHP_SELF']);

function menuAktif($page)
{
    global $halaman;
    return ($halaman == $page) ? 'active' : '';
}
?>

<style>
    :root {
        --sidebar-width: 250px;
    }

    /* SIDEBAR */
    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        position: fixed;
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: #fff;
        transition: 0.3s;
        z-index: 1000;
    }

    .sidebar .brand {
        font-size: 20px;
        font-weight: 600;
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, .2);
    }

    .sidebar a {
        display: block;
        color: #fff;
        padding: 12px 20px;
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, .15);
    }

    .sidebar a.active {
        background: rgba(255, 255, 255, .25);
        border-left: 4px solid #fff;
        font-weight: 600;
    }

    /* CONTENT */
    .content {
        margin-left: var(--sidebar-width);
        padding: 25px;
        transition: 0.3s;
    }

    /* TOGGLE BUTTON */
    .toggle-btn {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        background: #667eea;
        color: #fff;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        z-index: 1100;
    }

    /* MOBILE */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .content {
            margin-left: 0;
            padding-top: 70px;
        }

        .toggle-btn {
            display: block;
        }
    }
</style>

<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<div class="sidebar" id="sidebar">
    <div class="brand">
        Blog Pribadi<br>
        <small>Admin Panel</small>
    </div>

    <a href="dashboard.php" class="<?= menuAktif('dashboard.php'); ?>">
        🏠 Dashboard
    </a>

    <a href="tambah.php" class="<?= menuAktif('tambah.php'); ?>">
        ➕ Tambah Artikel
    </a>

    <a href="edit.php" class="<?= menuAktif('edit.php'); ?>">
        ✏️ Artikel
    </a>

    <hr class="text-light mx-3">

    <a href="logout.php">
        🚪 Logout
    </a>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
</script>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Dashboard Admin';
$adminName = $_SESSION['admin_user'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Kenangan Senja Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        :root {
            --primary: #c59b67;
            --primary-dark: #a37b4b;
            --bg-body: #0b0b0c;
            --bg-sidebar: #121214;
            --bg-surface: #18181b;
            --bg-card: #1f1f23;
            --border: rgba(197, 155, 103, 0.18);
            --border-subtle: rgba(255, 255, 255, 0.08);
            --text-main: #f4f4f5;
            --text-muted: #a1a1aa;
            --sidebar-w: 260px;
            --header-h: 70px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: var(--sidebar-w);
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0; left: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            height: var(--header-h);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 1.35rem;
            font-weight: 700;
            font-style: italic;
            color: #fff;
            text-decoration: none;
        }
        .sidebar-brand span { color: var(--primary); }
        .sidebar-badge {
            font-style: normal;
            font-size: 0.65rem;
            background: rgba(197, 155, 103, 0.15);
            color: var(--primary);
            border: 1px solid var(--border);
            padding: 2px 7px;
            border-radius: 99px;
            margin-left: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-menu { padding: 1.25rem 0.9rem; flex: 1; overflow-y: auto; }
        .menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            padding: 0 0.75rem;
            margin: 1rem 0 0.5rem;
        }
        .menu-label:first-child { margin-top: 0; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 0.9rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }
        .nav-link svg { width: 18px; height: 18px; }
        .nav-link:hover { background-color: rgba(255,255,255,0.04); color: #fff; }
        .nav-link.active {
            background: linear-gradient(135deg, rgba(197, 155, 103, 0.22), rgba(197, 155, 103, 0.08));
            color: var(--primary);
            border: 1px solid var(--border);
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid var(--border-subtle);
        }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.7rem 0.9rem;
            color: #f87171;
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: background 0.2s;
        }
        .logout-btn:hover { background: rgba(248, 113, 113, 0.1); }
        .logout-btn svg { width: 18px; height: 18px; }

        /* ================= MAIN WRAPPER & TOP HEADER ================= */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: var(--header-h);
            background-color: rgba(18, 18, 20, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .menu-toggle {
            display: none;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: #fff;
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
        }
        .page-heading h1 { font-size: 1.2rem; font-weight: 600; }
        .page-heading p { font-size: 0.78rem; color: var(--text-muted); }

        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .store-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: var(--primary);
            text-decoration: none;
            background: rgba(197, 155, 103, 0.1);
            border: 1px solid var(--border);
            padding: 6px 12px;
            border-radius: 8px;
            transition: 0.2s;
        }
        .store-link:hover { background: var(--primary); color: #000; }
        .store-link svg { width: 15px; height: 15px; }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 14px;
            border-left: 1px solid var(--border-subtle);
        }
        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #000;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        .profile-info { line-height: 1.2; }
        .profile-info strong { display: block; font-size: 0.85rem; }
        .profile-info span { font-size: 0.72rem; color: var(--text-muted); }

        /* ================= CONTENT AREA & CARDS ================= */
        .content { padding: 2rem; flex: 1; }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .kpi-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 1.35rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .kpi-card:hover { border-color: var(--border); }
        .kpi-label { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 6px; }
        .kpi-value { font-size: 1.55rem; font-weight: 700; color: #fff; }
        .kpi-sub { font-size: 0.74rem; color: var(--primary); margin-top: 4px; }
        .kpi-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: rgba(197, 155, 103, 0.12);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .panel {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 1.75rem;
        }
        .panel-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .panel-header h2 { font-size: 1.05rem; font-weight: 600; }
        .panel-body { padding: 1.5rem; }

        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.95rem 1.25rem; text-align: left; border-bottom: 1px solid var(--border-subtle); font-size: 0.86rem; vertical-align: middle; }
        th { background: rgba(255,255,255,0.02); color: var(--text-muted); font-weight: 600; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover td { background: rgba(255,255,255,0.015); }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 0.74rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-pending { background: rgba(250, 204, 21, 0.15); color: #facc15; }
        .badge-paid { background: rgba(56, 189, 248, 0.15); color: #38bdf8; }
        .badge-shipped { background: rgba(168, 85, 247, 0.15); color: #c084fc; }
        .badge-completed { background: rgba(74, 222, 128, 0.15); color: #4ade80; }
        .badge-cancelled { background: rgba(248, 113, 113, 0.15); color: #f87171; }

        /* Forms & Buttons */
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
        .form-group label { display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 6px; }
        input, select, textarea {
            width: 100%;
            padding: 0.6rem 0.85rem;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            color: #fff;
            border-radius: 8px;
            font-size: 0.86rem;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--primary); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.6rem 1.1rem;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #000; }
        .btn-primary:hover { opacity: 0.92; }
        .btn-sm { padding: 0.42rem 0.75rem; font-size: 0.78rem; }
        .btn-danger { background: rgba(248, 113, 113, 0.15); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.25); }
        .btn-danger:hover { background: #f87171; color: #000; }

        .alert {
            padding: 0.85rem 1.2rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.86rem;
            background: rgba(74, 222, 128, 0.12);
            border: 1px solid rgba(74, 222, 128, 0.3);
            color: #4ade80;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 950;
        }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-wrapper { margin-left: 0; }
            .menu-toggle { display: inline-flex; }
            .topbar { padding: 0 1rem; }
            .content { padding: 1.25rem; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <a href="index.php" class="sidebar-brand">
        kenangan<span>senja</span>. <span class="sidebar-badge">Admin</span>
    </a>

    <div class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <i data-feather="grid"></i>
            <span>Dashboard & Pesanan</span>
        </a>
        <a href="products.php" class="nav-link <?= $currentPage === 'products.php' ? 'active' : '' ?>">
            <i data-feather="package"></i>
            <span>Katalog Biji Kopi</span>
        </a>
        <a href="messages.php" class="nav-link <?= $currentPage === 'messages.php' ? 'active' : '' ?>">
            <i data-feather="mail"></i>
            <span>Pesan Pelanggan</span>
        </a>

        <div class="menu-label">Pintasan</div>
        <a href="../index.php" target="_blank" class="nav-link">
            <i data-feather="external-link"></i>
            <span>Lihat Website Toko</span>
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn" onclick="return confirm('Keluar dari panel admin?')">
            <i data-feather="log-out"></i>
            <span>Keluar (Logout)</span>
        </a>
    </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">
    <!-- TOP HEADER -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i data-feather="menu" width="20" height="20"></i>
            </button>
            <div class="page-heading">
                <h1><?= htmlspecialchars($pageTitle) ?></h1>
                <p><?= htmlspecialchars($pageSubtitle ?? 'Panel Manajemen Roastery Kopi Kenangan Senja') ?></p>
            </div>
        </div>

        <div class="topbar-right">
            <a href="../product.php" target="_blank" class="store-link">
                <i data-feather="shopping-bag"></i>
                <span>Katalog Publik</span>
            </a>
            <div class="admin-profile">
                <div class="avatar"><?= strtoupper(substr($adminName, 0, 1)) ?></div>
                <div class="profile-info">
                    <strong><?= htmlspecialchars(ucfirst($adminName)) ?></strong>
                    <span>Roastery Manager</span>
                </div>
            </div>
        </div>
    </header>

    <!-- CONTENT START -->
    <main class="content">
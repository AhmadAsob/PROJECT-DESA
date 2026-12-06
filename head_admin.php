<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Desa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --primary-soft: rgba(67, 97, 238, 0.1);
            --bg-body: #f8fafc;
            --sidebar-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            min-height: 100vh;
            background-color: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            border-right: 1px solid #e2e8f0;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar h2 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-muted);
            text-decoration: none;
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: var(--primary-soft);
            color: var(--primary);
            transform: translateX(4px);
        }

        .sidebar a.active {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 10px 15px -3px rgba(67, 97, 238, 0.3);
        }

        /* --- OVERLAY (Muncul saat sidebar buka di mobile) --- */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
            z-index: 950;
        }

        /* --- MAIN CONTAINER --- */
        .main-container {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            width: calc(100% - var(--sidebar-width));
        }

        /* --- TOPBAR --- */
        .topbar {
            height: 70px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 0 40px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            position: sticky;
            top: 0;
            border-bottom: 1px solid #e2e8f0;
            z-index: 900;
            gap: 15px;
        }

        /* Tombol Hamburger Mobile */
        .mobile-btn {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.1rem;
            margin-right: auto;
        }

        /* --- CONTENT AREA --- */
        .main-content {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            width: 100%;
        }

        .card {
            background: var(--white);
            border-radius: 20px;
            padding: 25px;
            box-shadow: var(--shadow);
            border: 1px solid #f1f5f9;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
                box-shadow: 20px 0 25px rgba(0, 0, 0, 0.1);
            }

            .sidebar-overlay.active {
                display: block;
            }

            .main-container {
                margin-left: 0;
                width: 100%;
            }

            .topbar {
                padding: 0 15px;
            }

            .mobile-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .user-info span {
                display: flex;
                font-size: 0.85rem;
                padding: 5px 10px;
            }

            .user-info a {
                font-size: 0.85rem;
                padding: 5px 10px;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="sidebar" id="sidebar">
        <h2><i class="fas fa-landmark"></i> Admin Desa</h2>
        <a href="dashboard_admin.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php') ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="register_pegawai.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'register_pegawai.php') ? 'active' : '' ?>">
            <i class="fas fa-user-plus"></i> Register Pegawai
        </a>
        <a href="list_data_pegawai.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'list_data_pegawai.php') ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Data Pegawai
        </a>
        <a href="agenda_admin.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'agenda_admin.php') ? 'active' : '' ?>">
            <i class="fas fa-calendar-alt"></i> Agenda
        </a>
        <a href="presensi_admin.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'presensi_admin.php') ? 'active' : '' ?>">
            <i class="fas fa-clipboard-check"></i> Presensi Pegawai
        </a>
        <a href="approval_cuti.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'approval_cuti.php') ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> Approval Cuti
        </a>

        <?php if ($_SESSION['role'] === 'superadmin') : ?>
            <a href="pengaturan.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'pengaturan.php') ? 'active' : '' ?>">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
            <a href="tambah_admin.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'tambah_admin.php') ? 'active' : '' ?>">
                <i class="fas fa-user-shield"></i> Tambah Admin
            </a>
        <?php endif; ?>
    </div>

    <div class="main-container">
        <div class="topbar">
            <button class="mobile-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-info" style="display:flex; align-items:center; gap:10px;">
                <span style="font-weight:700; color:var(--primary); background:var(--primary-soft); padding:6px 15px; border-radius:10px;">
                    <i class="fas fa-user-circle"></i> <?= $_SESSION['user']; ?>
                </span>
                <a href="logout.php" style="color:#ef4444; text-decoration:none; font-weight:700; background:#fef2f2; padding:6px 15px; border-radius:10px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <script>
            function toggleSidebar() {
                document.getElementById('sidebar').classList.toggle('active');
                document.getElementById('overlay').classList.toggle('active');
            }
        </script>
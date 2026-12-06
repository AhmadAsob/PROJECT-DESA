<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Desa Modern</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2e7d32; /* Hijau Desa yang lebih segar */
            --text-dark: #333;
            --bg-light: #f8f9fa;
        }

        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--bg-light); }

        /* --- Navbar Modern --- */
        .navbar {
            background: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 8%;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 10000;
            height: 80px;
        }

        .logo img { height: 50px; width: auto; transition: 0.3s; }

        /* --- Nav Links Desktop --- */
        .nav-links {
            display: flex;
            list-style: none;
            gap: 10px;
            margin: 0;
            padding: 0;
        }

        .nav-item { position: relative; display: flex; align-items: center; }

        .nav-link {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 14px;
            padding: 10px 20px;
            border-radius: 50px; /* Gaya kapsul modern */
            transition: 0.3s;
            cursor: pointer;
        }

        .nav-link:hover, .nav-item.active .nav-link {
            background: #e8f5e9;
            color: var(--primary-color);
        }

        /* --- Dropdown Style --- */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 110%;
            left: 0;
            background: #ffffff;
            min-width: 240px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-radius: 15px;
            padding: 10px;
            list-style: none;
            border: 1px solid rgba(0,0,0,0.05);
            z-index: 1000;
        }

        .dropdown-menu.show { 
            display: block !important; 
            animation: fadeInMove 0.3s ease forwards;
        }

        .dropdown-menu li a {
            padding: 12px 18px;
            display: block;
            text-decoration: none;
            color: #555;
            font-size: 14px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .dropdown-menu li a:hover {
            background: var(--primary-color);
            color: #ffffff !important;
            padding-left: 22px; /* Efek geser sedikit */
        }

        /* --- Mobile Styles --- */
        .menu-toggle { display: none; font-size: 24px; cursor: pointer; color: var(--text-dark); }

        @media (max-width: 992px) {
            .navbar { padding: 0 5%; height: 70px; }
            .menu-toggle { display: block; }

            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: white;
                padding: 20px 0;
                box-shadow: 0 10px 15px rgba(0,0,0,0.05);
                max-height: 80vh;
                overflow-y: auto;
            }

            .nav-links.active { display: flex; }

            .nav-item { flex-direction: column; align-items: flex-start; width: 100%; }

            .nav-link { 
                width: 100%; 
                padding: 15px 30px; 
                border-radius: 0; 
                display: flex; 
                justify-content: space-between; 
                box-sizing: border-box;
            }

            .dropdown-menu {
                position: static; /* Biar dorong konten ke bawah di mobile */
                width: 100%;
                box-shadow: none;
                border: none;
                background: #fdfdfd;
                padding: 0 0 0 20px;
                border-left: 3px solid var(--primary-color);
                border-radius: 0;
                margin: 5px 0;
            }
        }

        @keyframes fadeInMove {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="logo">
        <img src="images/gambar9.png" alt="Logo Desa">
    </a>

    <div class="menu-toggle" onclick="toggleMenu()">
        <i class="fas fa-bars" id="menu-icon"></i>
    </div>

    <ul class="nav-links" id="navLinks">
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Beranda</a></li>
        <li class="nav-item"><a href="kotak-saran.php" class="nav-link">Kotak Saran</a></li>
        <li class="nav-item"><a href="agenda.php" class="nav-link">Agenda</a></li>
        <li class="nav-item dropdown">
            <a href="javascript:void(0)" class="nav-link" id="dropBtn" onclick="toggleDropdown(event)">
                Profil <i class="fas fa-chevron-down" style="font-size: 11px; margin-left: 8px; transition: 0.3s;"></i>
            </a>
            <ul class="dropdown-menu" id="profileDropdown">
                <li><a href="data-umum.php">Data Umum Desa</a></li>
                <li><a href="sejarah.php">Sejarah Desa</a></li>
                <li><a href="visi-misi.php">Visi & Misi</a></li>
                <li><a href="profile.php">Perangkat Desa</a></li>
                <li><a href="infrastruktur.php">Infrastruktur Desa</a></li>
            </ul>
        </li>
    </ul>
</nav>

<script>
    const navLinks = document.getElementById('navLinks');
    const menuIcon = document.getElementById('menu-icon');
    const profileDropdown = document.getElementById('profileDropdown');
    const arrow = document.querySelector('.fa-chevron-down');

    function toggleMenu() {
        navLinks.classList.toggle('active');
        if (navLinks.classList.contains('active')) {
            menuIcon.classList.replace('fa-bars', 'fa-times');
        } else {
            menuIcon.classList.replace('fa-times', 'fa-bars');
            closeDropdown();
        }
    }

    function toggleDropdown(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isOpen = profileDropdown.classList.contains('show');
        
        if (isOpen) {
            closeDropdown();
        } else {
            profileDropdown.classList.add('show');
            arrow.style.transform = 'rotate(180deg)';
        }
    }

    function closeDropdown() {
        profileDropdown.classList.remove('show');
        arrow.style.transform = 'rotate(0deg)';
    }

    // Menutup menu jika klik di luar
    window.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            closeDropdown();
        }
        if (!e.target.closest('.navbar')) {
            navLinks.classList.remove('active');
            menuIcon.classList.replace('fa-times', 'fa-bars');
        }
    });
</script>

</body>
</html>
<?php
require_once __DIR__ . '/../../includes/config.php';
if (!isAdmin()) redirect('admin/login.php');

// Global Profil available from config.php or fetched here if needed
if (!isset($profil)) {
    $profil = $conn->query("SELECT * FROM profil LIMIT 1")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Dashboard' ?> | Hub Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pramuka: {
                            brown: '#8B4513',
                            yellow: '#FFD700',
                            red: '#FF0000',
                            krem: '#F5F5DC'
                        }
                    },
                    fontFamily: {
                        sans: ['Lexend', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body { @apply bg-pramuka-krem text-black font-sans; }
        }
        @layer components {
            .neubrutal-card {
                @apply bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] transition-all;
            }
            .neubrutal-btn {
                @apply border-4 border-black px-4 py-2 font-black uppercase tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all flex items-center justify-center gap-2;
            }
            .neubrutal-btn-sm {
                @apply border-2 border-black px-3 py-1 font-black uppercase text-xs shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-0.5 active:translate-y-0.5 transition-all flex items-center justify-center gap-1;
            }
            .neubrutal-input {
                @apply border-4 border-black p-3 focus:outline-none focus:bg-pramuka-yellow/10 font-bold w-full rounded-none transition-colors shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] focus:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)];
            }
            .neubrutal-sidebar-link {
                @apply flex items-center gap-3 px-6 py-4 border-b-4 border-black font-black uppercase text-sm hover:bg-pramuka-yellow transition-all text-black;
            }
            .neubrutal-sidebar-link.active {
                @apply bg-pramuka-yellow;
            }
        }

        :root {
            --sidebar-w: 280px;
        }

        .admin-layout { display: flex; min-height: 100vh; }
        
        .admin-sidebar {
            width: var(--sidebar-w);
            background: white;
            color: black;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            border-right: 4px solid black;
        }

        .sidebar-header {
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 4px solid black;
            background: #8B4513;
        }
        .sidebar-header img { 
            height: 60px; 
            @apply border-4 border-black bg-white p-2 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)];
        }

        .nav-section {
            padding: 15px 25px 5px;
            font-size: 11px;
            font-weight: 900;
            color: black;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: #e5e5e5;
            border-bottom: 4px solid black;
        }

        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            height: 100px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            border-bottom: 4px solid black;
            position: sticky;
            top: 0;
            z-index: 900;
        }
        .admin-topbar h1 { font-size: 28px; font-weight: 900; color: black; text-transform: uppercase; letter-spacing: -1px; }

        .admin-content { padding: 40px; flex: 1; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; border: 4px solid black; margin-bottom: 20px; }
        th { text-align: left; background: black; padding: 15px 20px; font-size: 12px; text-transform: uppercase; color: white; font-weight: 900; }
        td { padding: 15px 20px; font-size: 14px; border-bottom: 4px solid black; border-right: 4px solid black; color: black; font-weight: 700; background: white; }
        td:last-child { border-right: none; }
        tr:last-child td { border-bottom: none; }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .admin-sidebar.active {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
            .admin-topbar {
                padding: 0 20px;
                height: 70px;
            }
            .admin-topbar h1 { font-size: 18px; }
            .admin-content { padding: 20px; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.active { display: block; }
        }

        .badge { @apply border-2 border-black px-3 py-1 font-black text-[10px] uppercase shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]; }
        .badge-green { background: #4ADE80; }
        .badge-yellow { background: #FACC15; }
        
        .alert { @apply neubrutal-card p-4 mb-6 font-bold flex items-center gap-3; }
        .alert-success { background: #4ADE80; }
        .alert-danger { background: #F87171; }
    </style>
    <script>
        function toggleSidebar() {
            document.querySelector('.admin-sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
    </script>
</head>
<body>

<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg?v=3" alt="Logo">
        </div>

        <nav style="flex: 1; overflow-y: auto;">
            <div class="nav-section">Utama</div>
            <a href="<?= SITE_URL ?>/admin/" class="neubrutal-sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/pages/') === false ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>

            <div class="nav-section">Konfigurasi</div>
            <a href="<?= SITE_URL ?>/admin/pages/profil.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/profil.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-sliders-h"></i> Profil & Umum
            </a>
            <a href="<?= SITE_URL ?>/admin/pages/absensi.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/absensi.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-map-location-dot"></i> Config GPS
            </a>
            <a href="<?= SITE_URL ?>/admin/pages/pengurus.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/pengurus.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-users-cog"></i> Kepengurusan
            </a>

            <div class="nav-section">Pengguna</div>
            <a href="<?= SITE_URL ?>/admin/pages/pembina.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/pembina.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-chalkboard-teacher"></i> Pembina
            </a>
            <a href="<?= SITE_URL ?>/admin/pages/siswa.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/siswa.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-user-graduate"></i> Siswa
            </a>
        </nav>

        <div style="padding: 20px; border-top: 4px solid black;">
            <a href="<?= SITE_URL ?>/admin/logout.php" class="neubrutal-btn bg-pramuka-red text-white w-full">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div style="display: flex; align-items: center; gap: 20px;">
                <button onclick="toggleSidebar()" class="lg:hidden neubrutal-btn-sm bg-pramuka-yellow">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="italic underline decoration-pramuka-yellow decoration-8"><?= $pageTitle ?? 'Dashboard' ?></h1>
            </div>
            <div style="display: flex; align-items: center; gap: 24px;">
                <a href="<?= SITE_URL ?>" target="_blank" class="neubrutal-btn-sm bg-white hover:bg-pramuka-yellow">
                    Web <i class="fas fa-external-link-alt"></i>
                </a>
                <div class="hidden md:flex" style="align-items: center; gap: 15px; padding-left: 24px; border-left: 4px solid black;">
                    <div style="text-align: right;">
                        <p style="font-size: 14px; font-weight: 900; color: black;"><?= $_SESSION['user_nama'] ?></p>
                        <span style="font-size: 10px; color: black; font-weight: 800; text-transform: uppercase; background: #FFD700; px-1 border border-black shadow-[1px_1px_0px_0px_rgba(0,0,0,1)]">Administrator</span>
                    </div>
                    <div style="width: 50px; height: 50px; background: white; border: 4px solid black; display: flex; align-items: center; justify-content: center; color: black; font-size: 20px; shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
            </div>
        </header>
        <div class="admin-content">

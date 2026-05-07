<?php
require_once __DIR__ . '/../../includes/config.php';
if (!isPembina()) redirect('login.php');

// Fetch pembina data
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM pembina WHERE id=$user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Panel Pembina' ?> | Hub Pembina</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pramuka: {
                            brown: '#8B4513',
                            yellow: '#FFD700',
                            red: '#FF0000',
                            krem: '#F5F5DC',
                            emerald: '#10B981'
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
            .neubrutal-sidebar-link {
                @apply flex items-center gap-3 px-6 py-4 border-b-4 border-black font-black uppercase text-sm hover:bg-pramuka-emerald transition-all text-black;
            }
            .neubrutal-sidebar-link.active {
                @apply bg-pramuka-emerald text-white;
            }
            .neubrutal-input {
                @apply border-4 border-black p-3 focus:outline-none focus:bg-pramuka-emerald/10 font-bold w-full rounded-none transition-colors shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] focus:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)];
            }
        }

        :root {
            --sidebar-w: 280px;
        }

        .pembina-layout { display: flex; min-height: 100vh; }
        
        .pembina-sidebar {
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
            background: #10B981;
        }
        .sidebar-header img { 
            height: 60px; 
            @apply border-4 border-black bg-white p-2 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)];
        }

        .pembina-main {
            flex: 1;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
        }

        .pembina-topbar {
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
        .pembina-topbar h1 { font-size: 28px; font-weight: 900; color: black; text-transform: uppercase; letter-spacing: -1px; }

        .pembina-content { padding: 40px; flex: 1; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; border: 4px solid black; }
        th { text-align: left; background: black; padding: 15px 20px; font-size: 12px; text-transform: uppercase; color: white; font-weight: 900; }
        td { padding: 15px 20px; font-size: 14px; border-bottom: 4px solid black; border-right: 4px solid black; color: black; font-weight: 700; background: white; }
        td:last-child { border-right: none; }
        tr:last-child td { border-bottom: none; }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .pembina-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .pembina-sidebar.active {
                transform: translateX(0);
            }
            .pembina-main {
                margin-left: 0;
            }
            .pembina-topbar {
                padding: 0 20px;
                height: 70px;
            }
            .pembina-topbar h1 { font-size: 18px; }
            .pembina-content { padding: 20px; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.active { display: block; }
        }
    </style>
    <script>
        function toggleSidebar() {
            document.querySelector('.pembina-sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
    </script>
</head>
<body>

<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="pembina-layout">
    <aside class="pembina-sidebar">
        <div class="sidebar-header">
            <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg?v=3" alt="Logo">
        </div>

        <nav style="flex: 1; overflow-y: auto;">
            <div class="nav-section px-6 py-2 bg-gray-100 text-[10px] font-black uppercase tracking-widest border-b-4 border-black">Kegiatan</div>
            <a href="<?= SITE_URL ?>/pembina/" class="neubrutal-sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/pages/') === false ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/agenda.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/agenda.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-calendar-plus"></i> Agenda Absen
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/absensi.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/absensi.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-list-check"></i> Monitoring
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/penilaian.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/penilaian.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-award"></i> Penilaian
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/sku.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/sku.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-tasks"></i> Verifikasi SKU
            </a>

            <div class="nav-section px-6 py-2 bg-gray-100 text-[10px] font-black uppercase tracking-widest border-b-4 border-black">Konten</div>
            <a href="<?= SITE_URL ?>/pembina/pages/berita.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/berita.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-newspaper"></i> Berita
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/kegiatan.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/kegiatan.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-calendar-day"></i> Agenda Kegiatan
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/prestasi.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/prestasi.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-trophy"></i> Prestasi
            </a>
            <a href="<?= SITE_URL ?>/pembina/pages/galeri.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/galeri.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-images"></i> Galeri
            </a>

            <div class="nav-section px-6 py-2 bg-gray-100 text-[10px] font-black uppercase tracking-widest border-b-4 border-black">Lainnya</div>
            <a href="<?= SITE_URL ?>/pembina/pages/pesan.php" class="neubrutal-sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/pesan.php') !== false ? 'active' : '' ?>">
                <i class="fas fa-envelope"></i> Pesan
            </a>
        </nav>

        <div style="padding: 20px; border-top: 4px solid black;">
            <a href="<?= SITE_URL ?>/logout.php" class="neubrutal-btn bg-pramuka-red text-white w-full uppercase">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <main class="pembina-main">
        <header class="pembina-topbar">
            <div style="display: flex; align-items: center; gap: 20px;">
                <button onclick="toggleSidebar()" class="lg:hidden neubrutal-btn-sm bg-pramuka-yellow">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="italic underline decoration-pramuka-emerald decoration-8"><?= $pageTitle ?? 'Panel Pembina' ?></h1>
            </div>
            <div style="display: flex; align-items: center; gap: 24px;">
                <div style="display: flex; align-items: center; gap: 15px; padding-left: 24px; border-left: 4px solid black;">
                    <div style="text-align: right;">
                        <p style="font-size: 14px; font-weight: 900; color: black;"><?= htmlspecialchars($user['nama']) ?></p>
                        <span class="bg-pramuka-emerald text-white px-2 py-0.5 border-2 border-black font-black uppercase text-[10px] shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                            <?= htmlspecialchars($user['jabatan'] ?? 'Pembina') ?>
                        </span>
                    </div>
                    <div class="w-12 h-12 bg-white border-4 border-black flex items-center justify-center text-xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
            </div>
        </header>
        <div class="pembina-content">

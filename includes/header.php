<?php require_once __DIR__ . '/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME ?></title>
    <meta name="description" content="<?= isset($pageDesc) ? $pageDesc : 'Website resmi Pramuka SMPN 2 Katapang' ?>">
    
    <!-- Google Fonts: Lexend -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
            body { @apply bg-pramuka-krem text-black font-sans selection:bg-black selection:text-white; }
        }
        @layer components {
            .neubrutal-card {
                @apply bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] transition-all duration-200;
            }
            @media (max-width: 640px) {
                .neubrutal-card { @apply shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-[3px]; }
            }
            .neubrutal-btn {
                @apply border-4 border-black px-6 py-3 font-black uppercase tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all flex items-center justify-center gap-2;
            }
            @media (max-width: 640px) {
                .neubrutal-btn { @apply shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] px-4 py-2 text-sm border-[3px]; }
            }
            .neubrutal-btn-sm {
                @apply border-2 border-black px-4 py-2 font-black uppercase tracking-widest text-xs shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-0.5 active:translate-y-0.5 transition-all flex items-center justify-center gap-1;
            }
            .neubrutal-input {
                @apply border-4 border-black p-4 focus:outline-none focus:bg-pramuka-yellow/10 font-bold placeholder:text-gray-500;
            }
            @media (max-width: 640px) {
                .neubrutal-input { @apply border-[3px] p-3 text-sm; }
            }
            .nav-link {
                @apply font-black uppercase text-sm tracking-widest hover:underline decoration-4 decoration-pramuka-yellow underline-offset-4 transition-all;
            }
            .nav-link.active {
                @apply underline decoration-pramuka-brown decoration-4 underline-offset-4;
            }
        }
    </style>
</head>
<body>

<nav class="bg-white border-b-4 border-black sticky top-0 z-[1000]">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo Branding -->
        <a href="<?= SITE_URL ?>" class="flex items-center gap-4 group">
            <div class="neubrutal-card p-2 bg-white group-hover:rotate-6 transition-transform">
                <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg?v=3" alt="Logo" class="h-10 w-10">
            </div>
            <div class="flex flex-col">
                <h1 class="text-xl font-black uppercase tracking-tighter leading-none"><?= htmlspecialchars($profil['nama_gudep'] ?? 'PRAMUKA') ?></h1>
                <p class="text-[10px] font-black uppercase tracking-widest text-pramuka-brown">GUDEP <?= htmlspecialchars($profil['nomor_gudep'] ?? '-') ?></p>
            </div>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center gap-8">
            <ul class="flex items-center gap-8">
                <li><a href="<?= SITE_URL ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="<?= SITE_URL ?>/pages/profil.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : '' ?>">Profil</a></li>
                <li><a href="<?= SITE_URL ?>/pages/pengurus.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'pengurus.php' ? 'active' : '' ?>">Kepengurusan</a></li>
                <li><a href="<?= SITE_URL ?>/pages/kegiatan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kegiatan.php' ? 'active' : '' ?>">Kegiatan</a></li>
                <li><a href="<?= SITE_URL ?>/pages/prestasi.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'prestasi.php' ? 'active' : '' ?>">Prestasi</a></li>
            </ul>
            
            <a href="<?= SITE_URL ?>/login.php" class="neubrutal-btn bg-pramuka-yellow hover:bg-black hover:text-white text-xs py-2">
                <i class="fas fa-sign-in-alt"></i> Login Panel
            </a>
        </div>

        <!-- Mobile Toggle -->
        <button class="lg:hidden text-3xl border-4 border-black p-1 bg-pramuka-yellow shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none translate-y-0 active:translate-y-1 active:translate-x-1" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white border-t-4 border-black animate-slide-down">
        <ul class="flex flex-col font-black uppercase">
            <li><a href="<?= SITE_URL ?>" class="block p-6 border-b-4 border-black hover:bg-pramuka-yellow">Beranda</a></li>
            <li><a href="<?= SITE_URL ?>/pages/profil.php" class="block p-6 border-b-4 border-black hover:bg-pramuka-yellow">Profil</a></li>
            <li><a href="<?= SITE_URL ?>/pages/pengurus.php" class="block p-6 border-b-4 border-black hover:bg-pramuka-yellow">Kepengurusan</a></li>
            <li><a href="<?= SITE_URL ?>/pages/kegiatan.php" class="block p-6 border-b-4 border-black hover:bg-pramuka-yellow">Kegiatan</a></li>
            <li><a href="<?= SITE_URL ?>/pages/prestasi.php" class="block p-6 border-b-4 border-black hover:bg-pramuka-yellow">Prestasi</a></li>
            <li><a href="<?= SITE_URL ?>/login.php" class="block p-6 bg-pramuka-brown text-white italic">Login Panel <i class="fas fa-arrow-right"></i></a></li>
        </ul>
    </div>
</nav>


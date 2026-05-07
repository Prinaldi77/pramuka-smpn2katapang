<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    if (isAdmin()) redirect('admin/');
    if (isPembina()) redirect('pembina/');
    if (isSiswa()) redirect('siswa/');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Check in admin table
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['role'] = 'admin';
        redirect('admin/');
    }
    
    // Check in pembina table
    $stmt = $conn->prepare("SELECT * FROM pembina WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['role'] = 'pembina';
        redirect('pembina/');
    }

    // Check in siswa table
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['role'] = 'siswa';
        redirect('siswa/');
    }

    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= SITE_NAME ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            body {
                @apply relative overflow-hidden;
            }
            body::before {
                content: "";
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background-image: url('<?= SITE_URL ?>/assets/images/demoeskul.jpg');
                background-size: cover;
                background-position: center;
                filter: blur(4px); /* Blur sedikit dikurangi agar tekstur foto masih terasa */
                z-index: -1;
                @apply transition-all duration-1000;
            }
            /* Overlay Hitam Semi-Transparan */
            body::after {
                content: "";
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: -1;
            }
        }
        @layer components {
            .neubrutal-card {
                @apply bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] transition-all;
            }
            .neubrutal-btn {
                @apply border-4 border-black px-6 py-4 font-black uppercase tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] active:shadow-none active:translate-x-1 active:translate-y-1 transition-all flex items-center justify-center gap-2;
            }
            .neubrutal-input {
                @apply border-4 border-black p-4 focus:outline-none focus:bg-pramuka-yellow/10 font-bold placeholder:text-gray-600;
            }
            .outline-text {
                -webkit-text-stroke: 1.5px white;
                paint-order: stroke fill;
            }
        }
    </style>
</head>
<body class="font-sans min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-10">
        <!-- Left Side: Branding -->
        <div class="hidden lg:block space-y-10">
            <div class="inline-block neubrutal-card p-4 bg-white rotate-[-3deg] shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg" alt="Logo" class="h-24 w-24">
            </div>
            
            <div class="space-y-4">
                <h1 class="text-7xl font-black uppercase tracking-tighter leading-none flex flex-col gap-2">
                    <span class="text-white outline-text">Sistem</span>
                    <span class="bg-pramuka-yellow text-black border-4 border-black px-6 py-2 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] italic w-fit inline-block transform -rotate-1">Terpadu</span>
                    <span class="text-white outline-text">Pramuka</span>
                </h1>
                
                <p class="text-2xl font-black italic text-pramuka-yellow tracking-tight">
                    SMPN 2 Katapang <span class="text-white">/</span> Gudep <?= htmlspecialchars($profil['nomor_gudep'] ?? '-') ?>
                </p>
            </div>

            <div class="neubrutal-card bg-green-600 p-8 rotate-[1deg] border-4 border-black shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
                <p class="font-black italic text-white text-lg leading-relaxed">
                    "Membentuk generasi muda yang beriman, bertaqwa, dan berkarakter melalui pendidikan Kepramukaan yang inovatif."
                </p>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="neubrutal-card bg-white p-8 md:p-14 w-full max-w-md mx-auto lg:mx-0 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)]">
            <header class="mb-10">
                <h2 class="text-4xl font-black uppercase tracking-tighter mb-3">Login Akun</h2>
                <div class="h-3 w-24 bg-pramuka-brown border-2 border-black"></div>
            </header>

            <?php if ($error): ?>
                <div class="bg-pramuka-red text-white border-4 border-black p-4 mb-8 font-black uppercase italic shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                    <i class="fas fa-exclamation-triangle mr-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-8">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Username</label>
                    <input type="text" name="username" required class="neubrutal-input w-full" placeholder="MASUKKAN USERNAME">
                </div>

                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required class="neubrutal-input w-full" placeholder="MASUKKAN PASSWORD">
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-xl hover:text-pramuka-brown transition-colors">
                            <i class="fas fa-eye-slash" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="neubrutal-btn bg-pramuka-yellow w-full hover:bg-black hover:text-white group">
                        <span class="text-black font-black group-hover:text-white transition-colors">MASUK SEKARANG</span> <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>

            <div class="mt-16 pt-8 border-t-4 border-black flex flex-col sm:flex-row justify-between items-center gap-6">
                <a href="<?= SITE_URL ?>" class="font-black uppercase text-xs tracking-widest hover:underline flex items-center gap-2">
                    <i class="fas fa-house"></i> Beranda
                </a>
                <div class="flex flex-col items-end gap-1">
                    <span class="font-black text-[10px] uppercase tracking-[0.2em] bg-black text-white px-3 py-1 italic">© <?= date('Y') ?> SATRIA BATARA</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>

<?php
require_once '../includes/config.php';

if (isAdmin()) redirect('admin/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['role'] = 'admin';
        redirect('admin/');
    } else {
        $error = 'Username atau password admin salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Barisan Satria Batara</title>
    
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
                filter: blur(8px) brightness(0.6);
                z-index: -1;
                @apply transition-all duration-1000;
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
                @apply border-4 border-black p-4 focus:outline-none focus:bg-pramuka-yellow/10 font-bold placeholder:text-gray-500;
            }
        }
    </style>
</head>
<body class="bg-black font-sans min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md">
        <div class="neubrutal-card bg-pramuka-krem p-8 md:p-10">
            <header class="mb-10 text-center">
                <div class="inline-block neubrutal-card p-3 bg-white mb-6 transform -rotate-6">
                    <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg" alt="Logo" class="h-16 w-16">
                </div>
                <h2 class="text-3xl font-black uppercase tracking-tighter">Admin Panel</h2>
                <p class="font-bold text-sm italic bg-pramuka-yellow border-2 border-black inline-block px-2 mt-2">Restricted Access</p>
            </header>

            <?php if ($error): ?>
                <div class="bg-pramuka-red text-white border-4 border-black p-4 mb-8 font-black uppercase italic shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                    <i class="fas fa-shield-virus mr-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs">Admin Username</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fas fa-user-shield"></i></span>
                        <input type="text" name="username" required class="neubrutal-input w-full pl-12" placeholder="Username">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs">Admin Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><i class="fas fa-key"></i></span>
                        <input type="password" name="password" id="password" required class="neubrutal-input w-full pl-12" placeholder="Password">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="neubrutal-btn bg-black text-white w-full hover:bg-pramuka-yellow hover:text-black">
                        Akses Dashboard <i class="fas fa-unlock"></i>
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-6 border-t-4 border-black text-center">
                <a href="<?= SITE_URL ?>/login.php" class="font-black uppercase text-xs hover:underline italic">
                    <i class="fas fa-arrow-left"></i> Kembali ke Login Umum
                </a>
            </div>
        </div>
        
        <p class="text-center mt-8 text-white/50 font-black uppercase text-[10px] tracking-widest italic">
            Secure Administrator Portal v3.0
        </p>
    </div>

</body>
</html>

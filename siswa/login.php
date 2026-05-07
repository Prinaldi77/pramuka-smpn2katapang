<?php
require_once '../includes/config.php';
if (isSiswa()) redirect('siswa/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Check in siswa table
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $siswa = $stmt->get_result()->fetch_assoc();

    if ($siswa && password_verify($password, $siswa['password'])) {
        $_SESSION['user_id'] = $siswa['id'];
        $_SESSION['user_nama'] = $siswa['nama'];
        $_SESSION['role'] = 'siswa';
        redirect('siswa/');
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #6A0DAD;
            --primary-dark: #2E003E;
            --bg-light: #F3F4F6;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card { 
            background: white;
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header img { height: 100px; margin-bottom: 20px; }
        .login-header h1 { font-family: 'Montserrat', sans-serif; font-size: 24px; color: var(--primary-dark); }
        .login-header p { font-size: 14px; color: #666; margin-top: 5px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; font-size: 13px; margin-bottom: 8px; color: #444; }
        .form-group input { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            font-size: 15px;
            transition: 0.3s;
        }
        .form-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(106,13,173,0.1); }

        .btn-login { 
            width: 100%; 
            padding: 14px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 8px; 
            font-size: 16px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: 0.3s;
        }
        .btn-login:hover { background: var(--primary-dark); }

        .alert { 
            padding: 12px; 
            background: #FEE2E2; 
            color: #DC2626; 
            border-radius: 8px; 
            font-size: 14px; 
            margin-bottom: 20px;
            text-align: center;
        }
        .back-link { text-align: center; margin-top: 25px; }
        .back-link a { color: var(--primary); text-decoration: none; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <img src="<?= SITE_URL ?>/assets/images/logo-pramuka.png" alt="Logo">
        <h1>Portal Siswa</h1>
        <p><?= htmlspecialchars($profil['nama_gudep'] ?? 'Pramuka') ?></p>
    </div>

    <?php if ($error): ?><div class="alert"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username / NISN</label>
            <input type="text" name="username" required placeholder="Contoh: 12345678">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="********">
        </div>
        <button type="submit" class="btn-login">Masuk Portal</button>
    </form>

    <div class="back-link">
        <a href="<?= SITE_URL ?>"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>

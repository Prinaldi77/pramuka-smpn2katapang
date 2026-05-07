<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';
if (!isAdmin()) redirect('../../login.php');

$pageTitle = 'Kelola Data Siswa';
require_once '../includes/header.php';

$success = $error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM siswa WHERE id=$id")) {
        header("Location: siswa.php?success=deleted");
    } else {
        $error = "Gagal menghapus data: " . $conn->error;
    }
}
$edit = null;

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $nama     = sanitize($conn, $_POST['nama'] ?? '');
    $nisn     = sanitize($conn, $_POST['nisn'] ?? '');
    $kelas    = sanitize($conn, $_POST['kelas'] ?? '');
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!$nama || !$username) {
        $error = 'Nama dan Username wajib diisi.';
    } else {
        if ($id) {
            // Update
            $nisn_val = !empty($nisn) ? "'$nisn'" : "NULL";
            
            // Cek duplikat NISN jika diisi
            $check_nisn = false;
            if (!empty($nisn)) {
                $check_nisn = $conn->query("SELECT id FROM siswa WHERE nisn='$nisn' AND id != $id")->fetch_assoc();
            }

            if ($check_nisn) {
                $error = 'NISN sudah digunakan oleh siswa lain.';
            } else {
                // Proses Update Data
                $sql = "UPDATE siswa SET nama='$nama', nisn=" . ($nisn ? "'$nisn'" : "NULL") . ", kelas='$kelas', username='$username' WHERE id=$id";
                
                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $conn->query("UPDATE siswa SET password='$hashed' WHERE id=$id");
                }
                
                if ($conn->query($sql)) {
                    $success = "Data siswa berhasil diperbarui.";
                } else {
                    $error = "Gagal memperbarui data: " . $conn->error;
                }
            }
        } else {
            // Logika Tambah Siswa Baru
            $hashed = password_hash($password ?: 'siswa123', PASSWORD_DEFAULT);
            $sql = "INSERT INTO siswa (nama, nisn, kelas, username, password) VALUES ('$nama', " . ($nisn ? "'$nisn'" : "NULL") . ", '$kelas', '$username', '$hashed')";
            
            if ($conn->query($sql)) {
                $success = "Siswa berhasil ditambahkan.";
            } else {
                $error = "Gagal menambah siswa. NISN/Username mungkin sudah terdaftar.";
            }
        }
    }
}


// Fetch data for view
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM siswa WHERE id = " . (int)$_GET['edit'])->fetch_assoc();
}
if (isset($_GET['success'])) $success = "Operasi berhasil dilakukan.";

// Get list
$siswa = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
?>

<div class="mb-8">
    <?php if ($success): ?>
        <div class="neubrutal-card bg-green-400 p-4 flex items-center gap-3 font-black uppercase italic animate-fade-up">
            <i class="fas fa-check-circle text-2xl"></i> <?= $success ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="neubrutal-card bg-pramuka-red text-white p-4 flex items-center gap-3 font-black uppercase italic animate-fade-up">
            <i class="fas fa-exclamation-triangle text-2xl"></i> <?= $error ?>
        </div>
    <?php endif; ?>
</div>

<div class="neubrutal-card p-8 bg-white mb-12">
    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-8">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-user-plus mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Data Siswa' : 'Tambah Siswa Baru' ?></h3>
        <?php if ($edit): ?><a href="siswa.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Nama Lengkap</label>
                <input type="text" name="nama" required value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" class="neubrutal-input" placeholder="Nama Siswa">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">NISN</label>
                <input type="text" name="nisn" value="<?= htmlspecialchars($edit['nisn'] ?? '') ?>" class="neubrutal-input" placeholder="Nomor Induk Nasional">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Kelas / Regu</label>
                <input type="text" name="kelas" value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>" class="neubrutal-input" placeholder="Mis: VII-A / Garuda">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest text-blue-600">Username</label>
                <input type="text" name="username" required value="<?= htmlspecialchars($edit['username'] ?? '') ?>" class="neubrutal-input" placeholder="Username login">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest text-pramuka-red">Password <?= $edit ? '(Kosongkan jika tidak ganti)' : '' ?></label>
                <input type="password" name="password" class="neubrutal-input" placeholder="<?= $edit ? '********' : 'Default: siswa123' ?>">
            </div>
            <div class="pt-2">
                <button type="submit" class="neubrutal-btn bg-pramuka-yellow w-full py-3 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                    <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI DATA' : 'SIMPAN SISWA' ?>
                </button>
            </div>
        </div>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-users mr-3 text-pramuka-brown"></i> Daftar Seluruh Siswa</h3>
        <span class="badge badge-yellow"><?= $siswa->num_rows ?> Anggota</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20">NAMA LENGKAP</th>
                    <th class="p-4 border-r-4 border-white/20">NISN</th>
                    <th class="p-4 border-r-4 border-white/20">KELAS</th>
                    <th class="p-4 border-r-4 border-white/20">USERNAME</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($siswa->num_rows > 0): while ($s = $siswa->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black uppercase text-sm"><?= htmlspecialchars($s['nama']) ?></td>
                    <td class="p-4 border-r-4 border-black font-bold text-gray-600"><?= htmlspecialchars($s['nisn'] ?? '-') ?></td>
                    <td class="p-4 border-r-4 border-black">
                        <span class="badge badge-yellow"><?= htmlspecialchars($s['kelas'] ?? '-') ?></span>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <code class="bg-gray-100 px-2 py-1 border-2 border-black font-bold"><?= htmlspecialchars($s['username']) ?></code>
                    </td>
                    <td class="p-4 text-center flex justify-center gap-3">
                        <a href="?edit=<?= $s['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $s['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus data siswa ini?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-user-slash text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Belum ada data siswa.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

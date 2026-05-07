<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';

// 1. LOGIKA PEMROSESAN DATA
$success = $error = '';
$edit = null;
$uploadDir = '../../assets/images/pembina/';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM pembina WHERE id = $id");
    header("Location: pembina.php?success=deleted");
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)($_POST['id'] ?? 0);
    $nama      = sanitize($conn, $_POST['nama']);
    $jabatan   = sanitize($conn, $_POST['jabatan']);
    $nip       = sanitize($conn, $_POST['nip']);
    $deskripsi = sanitize($conn, $_POST['deskripsi']);
    $username  = sanitize($conn, $_POST['username']);
    $password  = $_POST['password'] ?? '';
    $urutan    = (int)($_POST['urutan'] ?? 0);
    $aktif     = (int)($_POST['aktif'] ?? 1);
    $foto      = sanitize($conn, $_POST['foto_lama'] ?? '');

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'pembina_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) $foto = $newName;
    }

    if (!$nama || !$username) {
        $error = "Nama dan Username wajib diisi.";
    } else {
        if ($id) {
            $sql = "UPDATE pembina SET nama='$nama', jabatan='$jabatan', nip='$nip', deskripsi='$deskripsi', urutan=$urutan, aktif=$aktif, foto='$foto', username='$username' WHERE id=$id";
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $conn->query("UPDATE pembina SET password='$hashed' WHERE id=$id");
            }
            if ($conn->query($sql)) $success = "Data pembina berhasil diperbarui.";
            else $error = "Gagal memperbarui data: " . $conn->error;
        } else {
            $hashed = password_hash($password ?: 'pembina123', PASSWORD_DEFAULT);
            $sql = "INSERT INTO pembina (nama, jabatan, nip, deskripsi, urutan, aktif, foto, username, password) VALUES ('$nama','$jabatan','$nip','$deskripsi',$urutan,$aktif,'$foto', '$username', '$hashed')";
            if ($conn->query($sql)) $success = "Pembina baru berhasil ditambahkan.";
            else $error = "Gagal menambahkan pembina: " . $conn->error;
        }
    }
}

// Fetch data for view
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM pembina WHERE id = " . (int)$_GET['edit'])->fetch_assoc();
}
if (isset($_GET['success'])) $success = "Operasi berhasil dilakukan.";

$pageTitle = 'Kelola Pembina & Akun';
require_once '../includes/header.php';

// Get list
$pembina = $conn->query("SELECT * FROM pembina ORDER BY urutan ASC, created_at DESC");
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
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-user-shield mr-3 text-pramuka-brown"></i> <?= $edit ? 'Edit Data Pembina' : 'Tambah Pembina Baru' ?></h3>
        <?php if ($edit): ?><a href="pembina.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
            <input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Nama Lengkap *</label>
                <input type="text" name="nama" required value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" class="neubrutal-input">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Jabatan</label>
                <input type="text" name="jabatan" value="<?= htmlspecialchars($edit['jabatan'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Pembina Satuan">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">NIP / NUPTK</label>
                <input type="text" name="nip" value="<?= htmlspecialchars($edit['nip'] ?? '') ?>" class="neubrutal-input">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest text-blue-600">Username Login</label>
                <input type="text" name="username" value="<?= htmlspecialchars($edit['username'] ?? '') ?>" class="neubrutal-input" placeholder="Untuk login portal">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest text-pramuka-red">Password <?= $edit ? '(Kosongkan jika tidak ganti)' : '' ?></label>
                <input type="password" name="password" class="neubrutal-input" placeholder="<?= $edit ? '********' : 'Default: pembina123' ?>">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Foto Profil</label>
                <input type="file" name="foto" accept="image/*" class="neubrutal-input bg-gray-50 text-xs">
            </div>
        </div>

        <div class="mt-6 space-y-2">
            <label class="block font-black uppercase text-xs tracking-widest">Deskripsi Singkat / Visi Pribadi</label>
            <textarea name="deskripsi" rows="3" class="neubrutal-input"><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Status Aktif</label>
                <select name="aktif" class="neubrutal-input">
                    <option value="1" <?= ($edit['aktif'] ?? 1) ? 'selected' : '' ?>>AKTIF</option>
                    <option value="0" <?= !($edit['aktif'] ?? 1) ? 'selected' : '' ?>>NON-AKTIF</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Urutan Tampil (Website)</label>
                <input type="number" name="urutan" value="<?= $edit['urutan'] ?? 0 ?>" class="neubrutal-input">
            </div>
        </div>

        <button type="submit" class="neubrutal-btn bg-pramuka-yellow mt-8 w-full md:w-auto px-12 py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
            <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI DATA PEMBINA' : 'SIMPAN PEMBINA BARU' ?>
        </button>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-list mr-3 text-pramuka-brown"></i> Daftar Seluruh Pembina</h3>
        <span class="badge badge-yellow"><?= $pembina->num_rows ?> Orang</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20">PEMBINA</th>
                    <th class="p-4 border-r-4 border-white/20">JABATAN / NIP</th>
                    <th class="p-4 border-r-4 border-white/20">USERNAME</th>
                    <th class="p-4 border-r-4 border-white/20">STATUS</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($pembina->num_rows > 0): while ($p = $pembina->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 border-2 border-black overflow-hidden bg-white flex-shrink-0">
                                <?php if ($p['foto']): ?>
                                    <img src="<?= SITE_URL ?>/assets/images/pembina/<?= $p['foto'] ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-500">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <span class="font-black uppercase text-sm"><?= htmlspecialchars($p['nama']) ?></span>
                        </div>
                    </td>
                    <td class="p-4 border-r-4 border-black font-bold">
                        <div class="text-sm"><?= htmlspecialchars($p['jabatan'] ?? '-') ?></div>
                        <div class="text-[10px] text-gray-500 italic uppercase"><?= htmlspecialchars($p['nip'] ?? 'NIP: -') ?></div>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <code class="bg-gray-100 px-2 py-1 border-2 border-black font-bold"><?= htmlspecialchars($p['username'] ?? '-') ?></code>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <span class="badge <?= $p['aktif'] ? 'badge-green' : 'bg-gray-300' ?>"><?= $p['aktif'] ? 'AKTIF' : 'NON-AKTIF' ?></span>
                    </td>
                    <td class="p-4 text-center flex justify-center gap-3 mt-3">
                        <a href="?edit=<?= $p['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $p['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus pembina ini?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-user-shield text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Belum ada data pembina.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

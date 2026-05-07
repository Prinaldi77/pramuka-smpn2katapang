<?php
require_once __DIR__ . '/../../includes/config.php';
$success = $error = ''; $edit = null;
$uploadDir = '../../assets/images/pengurus/';

// Logic Deletion (Must be before header to allow redirect)
if (isset($_GET['delete'])) { 
    $conn->query("DELETE FROM pengurus WHERE id=" . (int)$_GET['delete']); 
    header('Location: pengurus.php?success=deleted'); 
    exit(); 
}

// Logic POST (Tambah/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = (int)($_POST['id'] ?? 0);
    $nama    = sanitize($conn, $_POST['nama'] ?? '');
    $jabatan = sanitize($conn, $_POST['jabatan'] ?? '');
    $kelas   = sanitize($conn, $_POST['kelas'] ?? '');
    $periode = sanitize($conn, $_POST['periode'] ?? '');
    $urutan  = (int)($_POST['urutan'] ?? 0);
    $aktif   = (int)($_POST['aktif'] ?? 1);
    $foto    = sanitize($conn, $_POST['foto_lama'] ?? '');

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'pengurus_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) $foto = $newName;
    }

    if (!$nama) { $error = 'Nama wajib diisi.'; }
    elseif ($id) {
        $conn->query("UPDATE pengurus SET nama='$nama', jabatan='$jabatan', kelas='$kelas', periode='$periode', urutan=$urutan, aktif=$aktif, foto='$foto' WHERE id=$id");
        $success = 'Data berhasil diperbarui.';
    } else {
        $conn->query("INSERT INTO pengurus (nama, jabatan, kelas, periode, urutan, aktif, foto) VALUES ('$nama','$jabatan','$kelas','$periode',$urutan,$aktif,'$foto')");
        $success = 'Pengurus berhasil ditambahkan.';
    }
}

if (isset($_GET['edit'])) $edit = $conn->query("SELECT * FROM pengurus WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
if (isset($_GET['success'])) $success = 'Data berhasil diproses.';

$pageTitle = 'Kelola Dewan Ambalan';
require_once '../includes/header.php';
$pengurus = $conn->query("SELECT * FROM pengurus ORDER BY urutan ASC, created_at DESC");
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
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-users mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Data Pengurus' : 'Tambah Pengurus Baru' ?></h3>
        <?php if ($edit): ?><a href="pengurus.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Nama Lengkap *</label>
                <input type="text" name="nama" required value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" class="neubrutal-input" placeholder="Masukkan nama pengurus...">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Jabatan</label>
                <input type="text" name="jabatan" value="<?= htmlspecialchars($edit['jabatan'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Pradana/Pemimpin Regu">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Kelas</label>
                <input type="text" name="kelas" value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>" class="neubrutal-input" placeholder="mis. VIII A">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Periode Jabatan</label>
                <input type="text" name="periode" value="<?= htmlspecialchars($edit['periode'] ?? '') ?>" class="neubrutal-input" placeholder="mis. 2024/2025">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Urutan Tampilan</label>
                <input type="number" name="urutan" value="<?= $edit['urutan'] ?? 0 ?>" class="neubrutal-input">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Status Aktif</label>
                <select name="aktif" class="neubrutal-input">
                    <option value="1" <?= ($edit['aktif'] ?? 1) ? 'selected' : '' ?>>AKTIF</option>
                    <option value="0" <?= !($edit['aktif'] ?? 1) ? 'selected' : '' ?>>NON-AKTIF</option>
                </select>
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Foto Profil</label>
                <input type="file" name="foto" accept="image/*" class="neubrutal-input bg-gray-50 text-xs">
                <?php if ($edit && $edit['foto']): ?><p class="text-[10px] font-bold text-gray-500 italic mt-1 uppercase">File: <?= $edit['foto'] ?></p><?php endif; ?>
            </div>
        </div>
        <button type="submit" class="neubrutal-btn bg-pramuka-yellow mt-8 px-12 py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
            <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI PENGURUS' : 'SIMPAN PENGURUS' ?>
        </button>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-address-card mr-3 text-pramuka-brown"></i> Dewan Ambalan</h3>
        <span class="badge badge-yellow"><?= $pengurus->num_rows ?> Anggota</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20">NAMA</th>
                    <th class="p-4 border-r-4 border-white/20">JABATAN</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">KELAS</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">PERIODE</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($pengurus->num_rows > 0): while ($p = $pengurus->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black uppercase text-sm italic"><?= htmlspecialchars($p['nama']) ?></td>
                    <td class="p-4 border-r-4 border-black font-bold text-gray-700"><?= htmlspecialchars($p['jabatan'] ?? '-') ?></td>
                    <td class="p-4 border-r-4 border-black text-center font-bold"><?= htmlspecialchars($p['kelas'] ?? '-') ?></td>
                    <td class="p-4 border-r-4 border-black text-center font-bold text-xs uppercase"><?= htmlspecialchars($p['periode'] ?? '-') ?></td>
                    <td class="p-4 text-center flex justify-center gap-3 mt-1">
                        <a href="?edit=<?= $p['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $p['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus pengurus ini?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-user-slash text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Belum ada data pengurus.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

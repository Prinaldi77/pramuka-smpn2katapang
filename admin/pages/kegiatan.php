<?php
$pageTitle = 'Kelola Kegiatan';
require_once '../includes/header.php';

$success = $error = '';
$edit = null;
$uploadDir = '../../assets/images/kegiatan/';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $judul    = sanitize($conn, $_POST['judul'] ?? '');
    $deskripsi= sanitize($conn, $_POST['deskripsi'] ?? '');
    $tanggal  = sanitize($conn, $_POST['tanggal'] ?? '');
    $lokasi   = sanitize($conn, $_POST['lokasi'] ?? '');
    $kategori = sanitize($conn, $_POST['kategori'] ?? 'latihan');
    $status   = sanitize($conn, $_POST['status'] ?? 'selesai');
    $slug     = strtolower(preg_replace('/[^a-z0-9]+/', '-', $judul)) . '-' . time();

    // Upload foto
    $foto = sanitize($conn, $_POST['foto_lama'] ?? '');
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'kegiatan_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) {
            $foto = $newName;
        }
    }

    if (!$judul) { $error = 'Judul tidak boleh kosong.'; }
    elseif ($id) {
        $conn->query("UPDATE kegiatan SET judul='$judul', deskripsi='$deskripsi', tanggal=" . ($tanggal ? "'$tanggal'" : 'NULL') . ", lokasi='$lokasi', kategori='$kategori', status='$status', foto='$foto' WHERE id=$id");
        $success = 'Kegiatan berhasil diperbarui.';
    } else {
        $conn->query("INSERT INTO kegiatan (judul, slug, deskripsi, tanggal, lokasi, kategori, status, foto) VALUES ('$judul','$slug','$deskripsi'," . ($tanggal ? "'$tanggal'" : 'NULL') . ",'$lokasi','$kategori','$status','$foto')");
        $success = 'Kegiatan berhasil ditambahkan.';
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM kegiatan WHERE id=$id");
    header('Location: kegiatan.php?success=deleted'); exit();
}

if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM kegiatan WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

if (isset($_GET['success']) && $_GET['success'] === 'deleted') $success = 'Kegiatan berhasil dihapus.';

$kegiatan = $conn->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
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

<!-- Form Tambah/Edit -->
<div class="neubrutal-card p-8 bg-white mb-12">
    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-8">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-calendar-plus mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Data Kegiatan' : 'Tambah Kegiatan Baru' ?></h3>
        <?php if ($edit): ?><a href="kegiatan.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Judul Kegiatan *</label>
                <input type="text" name="judul" required value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" class="neubrutal-input" placeholder="Masukkan judul kegiatan...">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal" value="<?= $edit['tanggal'] ?? '' ?>" class="neubrutal-input">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Lokasi</label>
                <input type="text" name="lokasi" value="<?= htmlspecialchars($edit['lokasi'] ?? '') ?>" class="neubrutal-input" placeholder="Tempat kegiatan...">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Kategori</label>
                <select name="kategori" class="neubrutal-input">
                    <?php foreach(['latihan','perlombaan','kemah','sosial','lainnya'] as $kat): ?>
                    <option value="<?= $kat ?>" <?= ($edit['kategori'] ?? '') === $kat ? 'selected' : '' ?>><?= strtoupper($kat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Status</label>
                <select name="status" class="neubrutal-input">
                    <option value="upcoming" <?= ($edit['status'] ?? '') === 'upcoming' ? 'selected' : '' ?>>AKAN DATANG</option>
                    <option value="selesai" <?= ($edit['status'] ?? 'selesai') === 'selesai' ? 'selected' : '' ?>>SELESAI</option>
                </select>
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Deskripsi Detail</label>
                <textarea name="deskripsi" rows="4" class="neubrutal-input" placeholder="Jelaskan detail kegiatan..."><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Foto Utama <?= $edit ? '(Kosongkan jika tidak diganti)' : '' ?></label>
                <input type="file" name="foto" accept="image/*" class="neubrutal-input bg-gray-50 text-xs">
                <?php if ($edit && $edit['foto']): ?><p class="text-[10px] font-bold text-gray-500 italic mt-1 uppercase">File saat ini: <?= $edit['foto'] ?></p><?php endif; ?>
            </div>
        </div>
        <button type="submit" class="neubrutal-btn bg-pramuka-yellow mt-8 px-12 py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
            <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI KEGIATAN' : 'SIMPAN KEGIATAN' ?>
        </button>
    </form>
</div>

<!-- Tabel Data -->
<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-list mr-3 text-pramuka-brown"></i> Daftar Kegiatan</h3>
        <span class="badge badge-yellow"><?= $kegiatan->num_rows ?> Agenda</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20">JUDUL KEGIATAN</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">TANGGAL</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">KATEGORI</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">STATUS</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($kegiatan->num_rows > 0):
                while ($k = $kegiatan->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black uppercase text-sm italic"><?= htmlspecialchars($k['judul']) ?></td>
                    <td class="p-4 border-r-4 border-black text-center font-bold text-sm"><?= $k['tanggal'] ? date('d M Y', strtotime($k['tanggal'])) : '-' ?></td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <span class="badge bg-white border-black border-2 px-2 py-0.5 text-[10px]"><?= strtoupper($k['kategori']) ?></span>
                    </td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <span class="badge <?= $k['status'] === 'upcoming' ? 'badge-yellow' : 'badge-green' ?>"><?= $k['status'] === 'upcoming' ? 'AKAN DATANG' : 'SELESAI' ?></span>
                    </td>
                    <td class="p-4 text-center flex justify-center gap-3 mt-1">
                        <a href="?edit=<?= $k['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $k['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus kegiatan ini?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-calendar-times text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Belum ada agenda kegiatan.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

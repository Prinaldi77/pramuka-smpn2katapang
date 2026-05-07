<?php
$pageTitle = 'Kelola Galeri';
require_once '../includes/header.php';
$success = $error = ''; $edit = null;
$uploadDir = '../../assets/images/galeri/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)($_POST['id'] ?? 0);
    $judul     = sanitize($conn, $_POST['judul'] ?? '');
    $kategori  = sanitize($conn, $_POST['kategori'] ?? '');
    $keterangan= sanitize($conn, $_POST['keterangan'] ?? '');
    $urutan    = (int)($_POST['urutan'] ?? 0);
    $foto      = sanitize($conn, $_POST['foto_lama'] ?? '');

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'galeri_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) $foto = $newName;
    }

    if (!$judul) { $error = 'Judul wajib diisi.'; }
    elseif (!$foto) { $error = 'Foto wajib diunggah.'; }
    elseif ($id) {
        $conn->query("UPDATE galeri SET judul='$judul', kategori='$kategori', keterangan='$keterangan', urutan=$urutan, foto='$foto' WHERE id=$id");
        $success = 'Foto berhasil diperbarui.';
    } else {
        $conn->query("INSERT INTO galeri (judul, foto, kategori, keterangan, urutan) VALUES ('$judul','$foto','$kategori','$keterangan',$urutan)");
        $success = 'Foto berhasil ditambahkan.';
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $conn->query("SELECT foto FROM galeri WHERE id=$id")->fetch_assoc();
    if ($row && $row['foto'] && file_exists($uploadDir . $row['foto'])) @unlink($uploadDir . $row['foto']);
    $conn->query("DELETE FROM galeri WHERE id=$id");
    header('Location: galeri.php?success=deleted'); exit();
}
if (isset($_GET['edit'])) $edit = $conn->query("SELECT * FROM galeri WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
if (isset($_GET['success'])) $success = 'Foto berhasil dihapus.';
$galeri = $conn->query("SELECT * FROM galeri ORDER BY urutan ASC, created_at DESC");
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
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-camera-retro mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' ?></h3>
        <?php if ($edit): ?><a href="galeri.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Judul Foto *</label>
                <input type="text" name="judul" required value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" class="neubrutal-input" placeholder="Masukkan judul foto...">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Kategori Galeri</label>
                <input type="text" name="kategori" value="<?= htmlspecialchars($edit['kategori'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Kemah, Perlombaan, Latihan">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Upload Foto <?= $edit ? '(Opsional)' : '*' ?></label>
                <input type="file" name="foto" accept="image/*" <?= !$edit ? 'required' : '' ?> class="neubrutal-input bg-gray-50 text-xs">
                <?php if ($edit && $edit['foto']): ?>
                    <div class="mt-2 border-2 border-black p-1 inline-block"><img src="<?= SITE_URL ?>/assets/images/galeri/<?= htmlspecialchars($edit['foto']) ?>" class="h-16 w-24 object-cover"></div>
                <?php endif; ?>
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Urutan Tampilan</label>
                <input type="number" name="urutan" value="<?= $edit['urutan'] ?? 0 ?>" class="neubrutal-input">
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Keterangan Singkat</label>
                <textarea name="keterangan" rows="2" class="neubrutal-input" placeholder="Jelaskan tentang momen dalam foto ini..."><?= htmlspecialchars($edit['keterangan'] ?? '') ?></textarea>
            </div>
        </div>
        <button type="submit" class="neubrutal-btn bg-pramuka-yellow mt-8 px-12 py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
            <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI FOTO' : 'SIMPAN FOTO' ?>
        </button>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-images mr-3 text-pramuka-brown"></i> Koleksi Galeri</h3>
        <span class="badge badge-yellow"><?= $galeri->num_rows ?> Foto</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20 text-center">FOTO</th>
                    <th class="p-4 border-r-4 border-white/20">JUDUL MOMEN</th>
                    <th class="p-4 border-r-4 border-white/20">KATEGORI</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($galeri->num_rows > 0): while ($g = $galeri->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black text-center">
                        <div class="inline-block border-2 border-black p-0.5 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                            <img src="<?= SITE_URL ?>/assets/images/galeri/<?= htmlspecialchars($g['foto']) ?>" class="w-16 h-12 object-cover" onerror="this.style.display='none'">
                        </div>
                    </td>
                    <td class="p-4 border-r-4 border-black font-black uppercase text-sm italic"><?= htmlspecialchars($g['judul']) ?></td>
                    <td class="p-4 border-r-4 border-black font-bold text-gray-700 text-xs uppercase"><?= htmlspecialchars($g['kategori'] ?? '-') ?></td>
                    <td class="p-4 text-center flex justify-center gap-3 mt-1">
                        <a href="?edit=<?= $g['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $g['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus foto ini dari galeri?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="4" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-image text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Galeri masih kosong.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

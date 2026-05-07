<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';
if (!isPembina()) redirect('../../login.php');

$pageTitle = 'Kelola Galeri Foto';
require_once '../includes/header.php';

$success = $error = '';
$edit = null;
$uploadDir = '../../assets/images/galeri/';

// Pastikan folder upload ada
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)($_POST['id'] ?? 0);
    $judul     = sanitize($conn, $_POST['judul'] ?? '');
    $kategori  = sanitize($conn, $_POST['kategori'] ?? '');
    $keterangan= sanitize($conn, $_POST['keterangan'] ?? '');
    $urutan    = (int)($_POST['urutan'] ?? 0);
    $foto      = sanitize($conn, $_POST['foto_lama'] ?? '');

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'gal_'.time().'.'.$ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) {
            $foto = $newName;
        }
    }

    if (!$judul) { $error = 'Judul foto wajib diisi.'; }
    elseif (!$foto) { $error = 'Foto wajib diunggah.'; }
    elseif ($id) {
        $stmt = $conn->prepare("UPDATE galeri SET judul=?, kategori=?, keterangan=?, urutan=?, foto=? WHERE id=?");
        $stmt->bind_param("sssiis", $judul, $kategori, $keterangan, $urutan, $foto, $id);
        if ($stmt->execute()) $success = 'Foto galeri berhasil diperbarui.';
        else $error = 'Gagal memperbarui data: ' . $conn->error;
    } else {
        $stmt = $conn->prepare("INSERT INTO galeri (judul, foto, kategori, keterangan, urutan) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssssi", $judul, $foto, $kategori, $keterangan, $urutan);
        if ($stmt->execute()) $success = 'Foto baru berhasil ditambahkan ke galeri.';
        else $error = 'Gagal menambahkan data: ' . $conn->error;
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $conn->query("SELECT foto FROM galeri WHERE id=$id")->fetch_assoc();
    if ($row && $row['foto'] && file_exists($uploadDir . $row['foto'])) @unlink($uploadDir . $row['foto']);
    $conn->query("DELETE FROM galeri WHERE id=$id");
    redirect('pembina/pages/galeri.php?success=deleted');
}

if (isset($_GET['edit'])) $edit = $conn->query("SELECT * FROM galeri WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
if (isset($_GET['success']) && $_GET['success'] === 'deleted') $success = 'Foto berhasil dihapus dari galeri.';

$galeri = $conn->query("SELECT * FROM galeri ORDER BY urutan ASC, created_at DESC");
?>

<div class="mb-10">
    <?php if ($success): ?>
        <div class="neubrutal-card bg-green-400 p-5 flex items-center gap-4 font-black uppercase italic shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] animate-bounce-short">
            <i class="fas fa-check-circle text-2xl"></i> <?= $success ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="neubrutal-card bg-pramuka-red text-white p-5 flex items-center gap-4 font-black uppercase italic shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
            <i class="fas fa-triangle-exclamation text-2xl"></i> <?= $error ?>
        </div>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-20">
    <!-- Form Section -->
    <div class="neubrutal-card bg-white p-8">
        <div class="border-b-4 border-black pb-4 mb-8 flex items-center justify-between">
            <h3 class="text-xl font-black uppercase italic"><i class="fas fa-camera-retro mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Foto' : 'Foto Baru' ?></h3>
            <?php if ($edit): ?><a href="galeri.php" class="neubrutal-btn-sm bg-white">BATAL</a><?php endif; ?>
        </div>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>"><?php endif; ?>
            
            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Judul Momen / Kegiatan</label>
                <input type="text" name="judul" required value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Kemah Pelantikan...">
            </div>

            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Kategori</label>
                <input type="text" name="kategori" value="<?= htmlspecialchars($edit['kategori'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Kemah, Latihan, Lomba...">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Urutan</label>
                    <input type="number" name="urutan" value="<?= $edit['urutan'] ?? 0 ?>" class="neubrutal-input text-center">
                </div>
                <div class="space-y-2">
                    <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Foto Utama</label>
                    <input type="file" name="foto" <?= !$edit ? 'required' : '' ?> class="neubrutal-input bg-gray-50 text-[10px]">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Keterangan</label>
                <textarea name="keterangan" rows="2" class="neubrutal-input" placeholder="Ceritakan singkat momen ini..."><?= htmlspecialchars($edit['keterangan'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="neubrutal-btn bg-black text-white w-full py-4 shadow-[6px_6px_0px_0px_rgba(255,215,0,1)] uppercase font-black italic">
                <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI FOTO' : 'SIMPAN KE GALERI' ?>
            </button>
        </form>
    </div>

    <!-- Table Section -->
    <div class="lg:col-span-2 neubrutal-card bg-white overflow-hidden">
        <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
            <h3 class="text-xl font-black uppercase italic"><i class="fas fa-images mr-3 text-pramuka-emerald"></i> Koleksi Galeri</h3>
            <span class="badge badge-yellow"><?= $galeri->num_rows ?> Foto</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-none m-0">
                <thead>
                    <tr class="bg-black text-white text-[10px]">
                        <th class="p-4 text-center border-r-4 border-white/20 w-32">PREVIEW</th>
                        <th class="p-4 text-left border-r-4 border-white/20">JUDUL & KATEGORI</th>
                        <th class="p-4 text-center border-r-4 border-white/20">URUTAN</th>
                        <th class="p-4 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($galeri->num_rows > 0): while($g = $galeri->fetch_assoc()): ?>
                    <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                        <td class="p-4 border-r-4 border-black text-center">
                            <div class="inline-block border-2 border-black p-0.5 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] rotate-2">
                                <img src="<?= SITE_URL ?>/assets/images/galeri/<?= htmlspecialchars($g['foto']) ?>" class="w-20 h-14 object-cover" onerror="this.src='../../assets/images/no-image.jpg'">
                            </div>
                        </td>
                        <td class="p-4 border-r-4 border-black">
                            <div class="font-black uppercase text-sm italic"><?= htmlspecialchars($g['judul']) ?></div>
                            <span class="text-[9px] font-bold text-gray-500 uppercase tracking-widest"><?= htmlspecialchars($g['kategori'] ?: 'UMUM') ?></span>
                        </td>
                        <td class="p-4 border-r-4 border-black text-center font-black text-lg"><?= $g['urutan'] ?></td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="?edit=<?= $g['id'] ?>" class="neubrutal-btn-sm bg-white hover:bg-pramuka-yellow" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?= $g['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white" onclick="return confirm('Hapus foto ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center gap-4 text-gray-300">
                                <i class="fas fa-camera-rotate text-6xl opacity-40"></i>
                                <p class="font-black uppercase tracking-widest italic text-xs">Galeri foto masih kosong.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

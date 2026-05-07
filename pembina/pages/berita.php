<?php
$pageTitle = 'Kelola Berita';
require_once '../includes/header.php';
$success = $error = ''; $edit = null;
$uploadDir = '../../assets/images/berita/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)($_POST['id'] ?? 0);
    $judul     = sanitize($conn, $_POST['judul'] ?? '');
    $konten    = sanitize($conn, $_POST['konten'] ?? '');
    $ringkasan = sanitize($conn, $_POST['ringkasan'] ?? '');
    $kategori  = sanitize($conn, $_POST['kategori'] ?? '');
    $penulis   = sanitize($conn, $_POST['penulis'] ?? $_SESSION['user_nama']);
    $published = (int)($_POST['published'] ?? 1);
    $slug      = strtolower(preg_replace('/[^a-z0-9]+/', '-', $judul)) . '-' . time();
    $foto      = sanitize($conn, $_POST['foto_lama'] ?? '');

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'berita_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) $foto = $newName;
    }

    if (!$judul) { $error = 'Judul wajib diisi.'; }
    elseif ($id) {
        $conn->query("UPDATE berita SET judul='$judul', konten='$konten', ringkasan='$ringkasan', kategori='$kategori', penulis='$penulis', published=$published, foto='$foto' WHERE id=$id");
        $success = 'Berita berhasil diperbarui.';
    } else {
        $conn->query("INSERT INTO berita (judul, slug, konten, ringkasan, kategori, penulis, published, foto) VALUES ('$judul','$slug','$konten','$ringkasan','$kategori','$penulis',$published,'$foto')");
        $success = 'Berita berhasil ditambahkan.';
    }
}

if (isset($_GET['delete'])) { $conn->query("DELETE FROM berita WHERE id=" . (int)$_GET['delete']); header('Location: berita.php?success=deleted'); exit(); }
if (isset($_GET['edit'])) $edit = $conn->query("SELECT * FROM berita WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
if (isset($_GET['success'])) $success = 'Berita berhasil dihapus.';
$berita = $conn->query("SELECT * FROM berita ORDER BY created_at DESC");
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
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-pen-nib mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Data Berita' : 'Tulis Berita Baru' ?></h3>
        <?php if ($edit): ?><a href="berita.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Judul Berita *</label>
                <input type="text" name="judul" required value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" class="neubrutal-input" placeholder="Masukkan judul berita yang menarik...">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Kategori</label>
                <input type="text" name="kategori" value="<?= htmlspecialchars($edit['kategori'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Kegiatan, Pengumuman">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Penulis</label>
                <input type="text" name="penulis" value="<?= htmlspecialchars($edit['penulis'] ?? $_SESSION['user_nama']) ?>" class="neubrutal-input">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Foto Cover</label>
                <input type="file" name="foto" accept="image/*" class="neubrutal-input bg-gray-50 text-xs">
                <?php if ($edit && $edit['foto']): ?><p class="text-[10px] font-bold text-gray-500 italic mt-1 uppercase">File: <?= $edit['foto'] ?></p><?php endif; ?>
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Status Penerbitan</label>
                <select name="published" class="neubrutal-input">
                    <option value="1" <?= ($edit['published'] ?? 1) ? 'selected' : '' ?>>TERBITKAN SEKARANG</option>
                    <option value="0" <?= !($edit['published'] ?? 1) ? 'selected' : '' ?>>SIMPAN SEBAGAI DRAF</option>
                </select>
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Ringkasan (Snippet)</label>
                <textarea name="ringkasan" rows="2" class="neubrutal-input" placeholder="Cuplikan singkat isi berita..."><?= htmlspecialchars($edit['ringkasan'] ?? '') ?></textarea>
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Isi Berita Lengkap *</label>
                <textarea name="konten" rows="10" required class="neubrutal-input" placeholder="Tuliskan isi berita selengkapnya di sini..."><?= htmlspecialchars($edit['konten'] ?? '') ?></textarea>
            </div>
        </div>
        <button type="submit" class="neubrutal-btn bg-pramuka-yellow mt-8 px-12 py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
            <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI BERITA' : 'PUBLIKASIKAN BERITA' ?>
        </button>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-newspaper mr-3 text-pramuka-brown"></i> Daftar Berita</h3>
        <span class="badge badge-yellow"><?= $berita->num_rows ?> Artikel</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20">JUDUL ARTIKEL</th>
                    <th class="p-4 border-r-4 border-white/20">PENULIS</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">TANGGAL</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">STATUS</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($berita->num_rows > 0): while ($b = $berita->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black uppercase text-sm italic"><?= htmlspecialchars($b['judul']) ?></td>
                    <td class="p-4 border-r-4 border-black font-bold text-gray-700"><?= htmlspecialchars($b['penulis'] ?? '-') ?></td>
                    <td class="p-4 border-r-4 border-black text-center text-xs font-bold text-gray-500 uppercase"><?= date('d M Y', strtotime($b['created_at'])) ?></td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <span class="badge <?= $b['published'] ? 'badge-green' : 'bg-gray-300' ?>"><?= $b['published'] ? 'TERBIT' : 'DRAF' ?></span>
                    </td>
                    <td class="p-4 text-center flex justify-center gap-3 mt-1">
                        <a href="?edit=<?= $b['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $b['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus berita ini?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-file-alt text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Belum ada berita yang ditulis.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

<?php
$pageTitle = 'Kelola Prestasi';
require_once '../includes/header.php';
$success = $error = ''; $edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = (int)($_POST['id'] ?? 0);
    $nama_prestasi= sanitize($conn, $_POST['nama_prestasi'] ?? '');
    $penyelenggara= sanitize($conn, $_POST['penyelenggara'] ?? '');
    $tahun        = (int)($_POST['tahun'] ?? date('Y'));
    $tingkat      = sanitize($conn, $_POST['tingkat'] ?? 'sekolah');
    $kategori     = sanitize($conn, $_POST['kategori'] ?? '');
    $keterangan   = sanitize($conn, $_POST['keterangan'] ?? '');

    if (!$nama_prestasi) { $error = 'Nama prestasi wajib diisi.'; }
    elseif ($id) {
        $conn->query("UPDATE prestasi SET nama_prestasi='$nama_prestasi', penyelenggara='$penyelenggara', tahun=$tahun, tingkat='$tingkat', kategori='$kategori', keterangan='$keterangan' WHERE id=$id");
        $success = 'Prestasi berhasil diperbarui.';
    } else {
        $conn->query("INSERT INTO prestasi (nama_prestasi, penyelenggara, tahun, tingkat, kategori, keterangan) VALUES ('$nama_prestasi','$penyelenggara',$tahun,'$tingkat','$kategori','$keterangan')");
        $success = 'Prestasi berhasil ditambahkan.';
    }
}

if (isset($_GET['delete'])) { $conn->query("DELETE FROM prestasi WHERE id=" . (int)$_GET['delete']); header('Location: prestasi.php?success=deleted'); exit(); }
if (isset($_GET['edit'])) $edit = $conn->query("SELECT * FROM prestasi WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
if (isset($_GET['success'])) $success = 'Prestasi berhasil dihapus.';
$prestasi = $conn->query("SELECT * FROM prestasi ORDER BY tahun DESC, id DESC");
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
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-trophy mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Data Prestasi' : 'Tambah Prestasi Baru' ?></h3>
        <?php if ($edit): ?><a href="prestasi.php" class="neubrutal-btn-sm bg-white hover:bg-gray-100">Batal</a><?php endif; ?>
    </div>
    
    <form method="POST">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Nama Prestasi *</label>
                <input type="text" name="nama_prestasi" required value="<?= htmlspecialchars($edit['nama_prestasi'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Juara 1 Lomba Pionering">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Penyelenggara</label>
                <input type="text" name="penyelenggara" value="<?= htmlspecialchars($edit['penyelenggara'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Kwartir Cabang Kab. Bandung">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Tahun</label>
                <input type="number" name="tahun" value="<?= $edit['tahun'] ?? date('Y') ?>" min="2000" max="2099" class="neubrutal-input">
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Tingkat</label>
                <select name="tingkat" class="neubrutal-input">
                    <?php foreach(['sekolah','kecamatan','kabupaten','provinsi','nasional'] as $t): ?>
                    <option value="<?= $t ?>" <?= ($edit['tingkat'] ?? '') === $t ? 'selected' : '' ?>><?= strtoupper($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Kategori</label>
                <input type="text" name="kategori" value="<?= htmlspecialchars($edit['kategori'] ?? '') ?>" class="neubrutal-input" placeholder="mis. Pionering, Sandi, dll">
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="block font-black uppercase text-xs tracking-widest">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="3" class="neubrutal-input" placeholder="Jelaskan detail prestasi jika ada..."><?= htmlspecialchars($edit['keterangan'] ?? '') ?></textarea>
            </div>
        </div>
        <button type="submit" class="neubrutal-btn bg-pramuka-yellow mt-8 px-12 py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
            <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI PRESTASI' : 'SIMPAN PRESTASI' ?>
        </button>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-award mr-3 text-pramuka-brown"></i> Daftar Prestasi</h3>
        <span class="badge badge-yellow"><?= $prestasi->num_rows ?> Penghargaan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white">
                    <th class="p-4 border-r-4 border-white/20">NAMA PRESTASI</th>
                    <th class="p-4 border-r-4 border-white/20">PENYELENGGARA</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">TAHUN</th>
                    <th class="p-4 border-r-4 border-white/20 text-center">TINGKAT</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($prestasi->num_rows > 0): while ($p = $prestasi->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black uppercase text-sm italic"><?= htmlspecialchars($p['nama_prestasi']) ?></td>
                    <td class="p-4 border-r-4 border-black font-bold text-gray-700"><?= htmlspecialchars($p['penyelenggara'] ?? '-') ?></td>
                    <td class="p-4 border-r-4 border-black text-center font-bold"><?= $p['tahun'] ?></td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <span class="badge bg-white border-black border-2 px-2 py-0.5 text-[10px]"><?= strtoupper($p['tingkat']) ?></span>
                    </td>
                    <td class="p-4 text-center flex justify-center gap-3 mt-1">
                        <a href="?edit=<?= $p['id'] ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:scale-110" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?= $p['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" onclick="return confirm('Hapus data prestasi ini?')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-medal text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Belum ada data prestasi.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

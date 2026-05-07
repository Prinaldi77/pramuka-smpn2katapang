<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';
if (!isPembina()) redirect('../../login.php');

$pageTitle = 'Kelola Agenda Kegiatan';
require_once '../includes/header.php';

$success = $error = '';
$edit = null;
$uploadDir = '../../assets/images/kegiatan/';

// Pastikan folder upload ada
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $judul    = sanitize($conn, $_POST['judul'] ?? '');
    $deskripsi= sanitize($conn, $_POST['deskripsi'] ?? '');
    $tanggal  = sanitize($conn, $_POST['tanggal'] ?? '');
    $lokasi   = sanitize($conn, $_POST['lokasi'] ?? '');
    $kategori = sanitize($conn, $_POST['kategori'] ?? 'latihan');
    $status   = sanitize($conn, $_POST['status'] ?? 'upcoming');
    $slug     = strtolower(preg_replace('/[^a-z0-9]+/', '-', $judul)) . '-' . time();

    // Upload foto
    $foto = sanitize($conn, $_POST['foto_lama'] ?? '');
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $newName = 'keg_'.time().'.'.$ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $newName)) {
            $foto = $newName;
        }
    }

    if (!$judul) { $error = 'Judul kegiatan wajib diisi.'; }
    elseif ($id) {
        $stmt = $conn->prepare("UPDATE kegiatan SET judul=?, deskripsi=?, tanggal=?, lokasi=?, kategori=?, status=?, foto=? WHERE id=?");
        $stmt->bind_param("sssssssi", $judul, $deskripsi, $tanggal, $lokasi, $kategori, $status, $foto, $id);
        if ($stmt->execute()) $success = 'Agenda kegiatan berhasil diperbarui.';
        else $error = 'Gagal memperbarui data: ' . $conn->error;
    } else {
        $stmt = $conn->prepare("INSERT INTO kegiatan (judul, slug, deskripsi, tanggal, lokasi, kategori, status, foto) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssss", $judul, $slug, $deskripsi, $tanggal, $lokasi, $kategori, $status, $foto);
        if ($stmt->execute()) $success = 'Agenda kegiatan baru berhasil ditambahkan.';
        else $error = 'Gagal menambahkan data: ' . $conn->error;
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM kegiatan WHERE id=$id");
    redirect('pembina/pages/kegiatan.php?success=deleted');
}

if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM kegiatan WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

if (isset($_GET['success']) && $_GET['success'] === 'deleted') $success = 'Agenda kegiatan berhasil dihapus.';

$kegiatan = $conn->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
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

<div class="grid grid-cols-1 xl:grid-cols-3 gap-12 mb-20">
    <!-- Form Section -->
    <div class="neubrutal-card bg-white p-8">
        <div class="border-b-4 border-black pb-4 mb-8 flex items-center justify-between">
            <h3 class="text-xl font-black uppercase italic"><i class="fas fa-calendar-plus mr-3 text-pramuka-yellow"></i> <?= $edit ? 'Edit Agenda' : 'Agenda Baru' ?></h3>
            <?php if ($edit): ?><a href="kegiatan.php" class="neubrutal-btn-sm bg-white">BATAL</a><?php endif; ?>
        </div>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><input type="hidden" name="foto_lama" value="<?= $edit['foto'] ?>"><?php endif; ?>
            
            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Judul Kegiatan</label>
                <input type="text" name="judul" required value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" class="neubrutal-input" placeholder="Nama kegiatan...">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Tanggal</label>
                    <input type="date" name="tanggal" value="<?= $edit['tanggal'] ?? '' ?>" class="neubrutal-input text-xs">
                </div>
                <div class="space-y-2">
                    <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Kategori</label>
                    <select name="kategori" class="neubrutal-input text-xs uppercase">
                        <?php foreach(['latihan','perlombaan','kemah','sosial','lainnya'] as $kat): ?>
                        <option value="<?= $kat ?>" <?= ($edit['kategori'] ?? '') === $kat ? 'selected' : '' ?>><?= $kat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Lokasi</label>
                <input type="text" name="lokasi" value="<?= htmlspecialchars($edit['lokasi'] ?? '') ?>" class="neubrutal-input" placeholder="Tempat pelaksanaan...">
            </div>

            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Status</label>
                <select name="status" class="neubrutal-input uppercase font-black italic">
                    <option value="upcoming" <?= ($edit['status'] ?? '') === 'upcoming' ? 'selected' : '' ?>>Akan Datang</option>
                    <option value="selesai" <?= ($edit['status'] ?? '') === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="neubrutal-input" placeholder="Keterangan kegiatan..."><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Poster / Foto</label>
                <input type="file" name="foto" class="neubrutal-input bg-gray-50 text-[10px]">
                <?php if ($edit && $edit['foto']): ?>
                    <p class="text-[9px] font-bold text-pramuka-emerald mt-1 italic uppercase">File: <?= $edit['foto'] ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="neubrutal-btn bg-pramuka-yellow w-full py-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] uppercase font-black italic">
                <i class="fas fa-save mr-2"></i> <?= $edit ? 'PERBARUI DATA' : 'SIMPAN AGENDA' ?>
            </button>
        </form>
    </div>

    <!-- Table Section -->
    <div class="xl:col-span-2 neubrutal-card bg-white overflow-hidden">
        <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
            <h3 class="text-xl font-black uppercase italic"><i class="fas fa-list-ul mr-3 text-pramuka-emerald"></i> Daftar Agenda</h3>
            <span class="badge badge-yellow"><?= $kegiatan->num_rows ?> Kegiatan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-none m-0">
                <thead>
                    <tr class="bg-black text-white text-[10px]">
                        <th class="p-4 text-left border-r-4 border-white/20">KEGIATAN</th>
                        <th class="p-4 text-center border-r-4 border-white/20">WAKTU & TEMPAT</th>
                        <th class="p-4 text-center border-r-4 border-white/20">STATUS</th>
                        <th class="p-4 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($kegiatan->num_rows > 0): while($k = $kegiatan->fetch_assoc()): ?>
                    <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                        <td class="p-4 border-r-4 border-black">
                            <div class="font-black uppercase text-sm italic"><?= htmlspecialchars($k['judul']) ?></div>
                            <span class="bg-black text-white text-[9px] px-1 font-bold uppercase"><?= $k['kategori'] ?></span>
                        </td>
                        <td class="p-4 border-r-4 border-black text-center">
                            <div class="font-bold text-xs"><?= $k['tanggal'] ? date('d M Y', strtotime($k['tanggal'])) : 'TBA' ?></div>
                            <div class="text-[10px] text-gray-500 uppercase font-black italic mt-1"><?= htmlspecialchars($k['lokasi'] ?: '-') ?></div>
                        </td>
                        <td class="p-4 border-r-4 border-black text-center">
                            <?php if ($k['status'] === 'upcoming'): ?>
                                <span class="badge badge-yellow italic font-black text-[9px]">Akan Datang</span>
                            <?php else: ?>
                                <span class="badge bg-green-400 border-2 border-black italic font-black text-[9px]">Selesai</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="?edit=<?= $k['id'] ?>" class="neubrutal-btn-sm bg-white hover:bg-pramuka-yellow" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?= $k['id'] ?>" class="neubrutal-btn-sm bg-pramuka-red text-white" onclick="return confirm('Hapus agenda ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center gap-4 text-gray-300">
                                <i class="fas fa-calendar-xmark text-6xl opacity-40"></i>
                                <p class="font-black uppercase tracking-widest italic text-xs">Belum ada agenda kegiatan.</p>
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

<?php
$pageTitle = 'Verifikasi SKU';
require_once '../includes/header.php';

$success = $error = '';
$pembina_id = $_SESSION['user_id'];

// Handle Verification
if (isset($_POST['verify_sku'])) {
    $id = (int)$_POST['id'];
    $status = sanitize($conn, $_POST['status']);
    $catatan = sanitize($conn, $_POST['catatan']);
    
    $sql = "UPDATE sku_progress SET status='$status', catatan='$catatan', verified_at=NOW(), verified_by=$pembina_id WHERE id=$id";
    if($conn->query($sql)) $success = "Verifikasi SKU berhasil diperbarui!";
    else $error = "Gagal memproses verifikasi.";
}

// Fetch Pending & Recent Verifications
$sku_list = $conn->query("SELECT sk.*, s.nama, s.kelas, s.nisn, m.judul as sku_judul, m.poin 
                         FROM sku_progress sk 
                         JOIN siswa s ON sk.siswa_id = s.id 
                         JOIN sku_materi m ON sk.materi_id = m.id 
                         ORDER BY sk.status DESC, sk.created_at DESC");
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

<div class="neubrutal-card bg-white overflow-hidden mb-12">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-tasks mr-3 text-pramuka-emerald"></i> Antrian Verifikasi SKU</h3>
        <span class="badge bg-pramuka-emerald text-white border-2 border-black uppercase font-bold italic"><?= $sku_list->num_rows ?> Pengajuan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white text-xs">
                    <th class="p-4 text-left border-r-4 border-white/20">SISWA</th>
                    <th class="p-4 text-left border-r-4 border-white/20">MATERI SKU & JAWABAN</th>
                    <th class="p-4 text-center border-r-4 border-white/20">TGL PENGAJUAN</th>
                    <th class="p-4 text-center border-r-4 border-white/20">STATUS</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if($sku_list && $sku_list->num_rows > 0): while($s = $sku_list->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black">
                        <div class="font-black uppercase text-sm italic"><?= htmlspecialchars($s['nama']) ?></div>
                        <div class="text-[10px] font-bold text-gray-500 uppercase mt-1">NISN: <?= $s['nisn'] ?> • <?= htmlspecialchars($s['kelas']) ?></div>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <div class="text-xs font-black uppercase tracking-tight mb-2"><span class="text-pramuka-emerald">POIN <?= $s['poin'] ?>:</span> <?= htmlspecialchars($s['sku_judul']) ?></div>
                        <?php if($s['jawaban']): ?>
                            <div class="bg-white border-2 border-black p-3 text-xs italic font-bold text-gray-600 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                "<?= htmlspecialchars($s['jawaban']) ?>"
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 border-r-4 border-black text-center font-bold text-xs uppercase italic text-gray-500">
                        <?= date('d M Y', strtotime($s['created_at'])) ?>
                    </td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <?php if($s['status'] == 'pending'): ?>
                            <span class="badge bg-yellow-400 border-2 border-black font-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">PENDING</span>
                        <?php elseif($s['status'] == 'approved'): ?>
                            <span class="badge bg-green-500 text-white border-2 border-black font-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">LULUS</span>
                        <?php else: ?>
                            <span class="badge bg-pramuka-red text-white border-2 border-black font-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">DITOLAK</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-center">
                        <?php if($s['status'] == 'pending'): ?>
                            <button onclick="openModal(<?= $s['id'] ?>, '<?= addslashes($s['sku_judul']) ?>')" class="neubrutal-btn-sm bg-pramuka-emerald text-white px-4 py-2 text-[10px] shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1">
                                VERIFIKASI
                            </button>
                        <?php else: ?>
                            <span class="text-[10px] font-black uppercase text-gray-400 italic"><i class="fas fa-check-double mr-1"></i> SELESAI</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-400">
                            <i class="fas fa-tasks text-6xl"></i>
                            <p class="font-black uppercase tracking-widest italic">Tidak ada antrian verifikasi.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Verification Modal -->
<div id="skuModal" class="hidden fixed inset-0 bg-black/60 z-[10000] items-center justify-center p-4 backdrop-blur-sm">
    <div class="neubrutal-card bg-white w-full max-w-md animate-fade-up">
        <div class="p-6 border-b-4 border-black bg-pramuka-emerald text-white flex items-center justify-between">
            <h3 class="font-black uppercase italic tracking-wider">Verifikasi SKU</h3>
            <button onclick="closeModal()" class="hover:rotate-90 transition-transform"><i class="fas fa-times text-2xl"></i></button>
        </div>
        <div class="p-8">
            <p id="modalMateri" class="font-black uppercase italic text-sm text-gray-600 border-l-4 border-pramuka-emerald pl-4 mb-8"></p>
            
            <form method="POST" class="space-y-6">
                <input type="hidden" name="id" id="modalId">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest">Keputusan Akhir</label>
                    <select name="status" class="neubrutal-input">
                        <option value="approved">SETUJUI (LULUS POIN)</option>
                        <option value="rejected">TOLAK (PERLU PERBAIKAN)</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest">Catatan Pembina</label>
                    <textarea name="catatan" rows="4" class="neubrutal-input" placeholder="Tambahkan evaluasi atau masukan untuk siswa..."></textarea>
                </div>
                
                <button type="submit" name="verify_sku" class="neubrutal-btn bg-pramuka-emerald text-white w-full py-4 text-lg shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                    <i class="fas fa-save mr-2"></i> SIMPAN HASIL
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openModal(id, materi) {
    document.getElementById('modalId').value = id;
    document.getElementById('modalMateri').innerText = materi;
    document.getElementById('skuModal').classList.remove('hidden');
    document.getElementById('skuModal').classList.add('flex');
}
function closeModal() {
    document.getElementById('skuModal').classList.remove('flex');
    document.getElementById('skuModal').classList.add('hidden');
}
</script>

<?php require_once '../includes/footer.php'; ?>

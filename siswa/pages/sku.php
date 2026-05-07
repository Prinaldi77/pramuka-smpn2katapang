<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';
if (!isSiswa()) redirect('../../login.php');

$pageTitle = 'SKU Digital';
require_once '../includes/header.php';

$success = $error = '';
$user_id = $_SESSION['user_id'];

// Handle request verifikasi
if (isset($_POST['submit_sku'])) {
    $materi_id = (int)$_POST['materi_id'];
    $jawaban   = sanitize($conn, $_POST['jawaban']);
    
    $cek = $conn->query("SELECT id FROM sku_progress WHERE siswa_id=$user_id AND materi_id=$materi_id")->fetch_assoc();
    if (!$cek) {
        $sql = "INSERT INTO sku_progress (siswa_id, materi_id, jawaban, status) VALUES ($user_id, $materi_id, '$jawaban', 'pending')";
        if($conn->query($sql)) $success = 'Permintaan verifikasi telah dikirim ke Pembina.';
        else $error = 'Gagal mengirim permintaan.';
    } else {
        $error = 'Anda sudah mengajukan verifikasi untuk poin ini.';
    }
}

// Fetch master SKU
$sku_master = $conn->query("SELECT * FROM sku_materi ORDER BY tingkat, id ASC");

// Fetch my progress
$progress = [];
$res_p = $conn->query("SELECT * FROM sku_progress WHERE siswa_id=$user_id");
while($row = $res_p->fetch_assoc()) {
    $progress[$row['materi_id']] = $row['status'];
}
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
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-book-open mr-3 text-pramuka-yellow"></i> Daftar Syarat Kecakapan Umum</h3>
        <span class="badge badge-yellow"><?= $sku_master->num_rows ?> POIN TERSEDIA</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white text-xs">
                    <th class="p-4 text-left border-r-4 border-white/20">POIN</th>
                    <th class="p-4 text-left border-r-4 border-white/20">TINGKAT</th>
                    <th class="p-4 text-left border-r-4 border-white/20">BUTIR PERNYATAAN SKU</th>
                    <th class="p-4 text-center border-r-4 border-white/20">STATUS</th>
                    <th class="p-4 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php while($s = $sku_master->fetch_assoc()): 
                    $curr_status = $progress[$s['id']] ?? 'belum';
                ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black text-gray-400 italic text-lg">#<?= $s['poin'] ?></td>
                    <td class="p-4 border-r-4 border-black">
                        <span class="bg-black text-white px-3 py-1 border-2 border-black font-black uppercase text-[10px] italic shadow-[2px_2px_0px_0px_rgba(255,215,0,1)] inline-block"><?= strtoupper($s['tingkat']) ?></span>
                    </td>
                    <td class="p-4 border-r-4 border-black font-bold text-sm text-gray-800 leading-relaxed">
                        <?= htmlspecialchars($s['judul']) ?>
                    </td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <?php if($curr_status == 'pending'): ?>
                            <span class="badge bg-yellow-400 border-2 border-black font-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] uppercase">Menunggu</span>
                        <?php elseif($curr_status == 'approved'): ?>
                            <span class="badge bg-pramuka-emerald text-white border-2 border-black font-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] uppercase">Lulus</span>
                        <?php elseif($curr_status == 'rejected'): ?>
                            <span class="badge bg-pramuka-red text-white border-2 border-black font-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] uppercase">Ditolak</span>
                        <?php else: ?>
                            <span class="badge bg-gray-100 text-gray-400 border-2 border-black font-black italic uppercase">Belum</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-center">
                        <?php if($curr_status == 'belum' || $curr_status == 'rejected'): ?>
                            <button onclick="openSkuModal(<?= $s['id'] ?>, '<?= addslashes($s['judul']) ?>')" class="neubrutal-btn-sm bg-pramuka-yellow px-4 py-2 text-[10px] shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1">
                                AJUKAN UJI
                            </button>
                        <?php else: ?>
                            <div class="text-2xl <?= $curr_status == 'approved' ? 'text-pramuka-emerald' : 'text-gray-200' ?>">
                                <i class="fas <?= $curr_status == 'approved' ? 'fa-certificate' : 'fa-clock' ?>"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Pengajuan SKU -->
<div id="skuModal" class="hidden fixed inset-0 bg-black/60 z-[10000] items-center justify-center p-4 backdrop-blur-sm">
    <div class="neubrutal-card bg-white w-full max-w-lg animate-fade-up">
        <div class="p-6 border-b-4 border-black bg-pramuka-yellow text-black flex items-center justify-between">
            <h3 class="font-black uppercase italic tracking-wider">Ajukan Verifikasi SKU</h3>
            <button onclick="closeSkuModal()" class="hover:rotate-90 transition-transform"><i class="fas fa-times text-2xl"></i></button>
        </div>
        <div class="p-8">
            <div id="modalMateri" class="font-black uppercase italic text-sm text-gray-600 border-l-4 border-pramuka-yellow pl-4 mb-8"></div>
            
            <form method="POST" class="space-y-6">
                <input type="hidden" name="materi_id" id="modalId">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest">Tulis Jawaban / Bukti Pengujian</label>
                    <textarea name="jawaban" rows="5" required class="neubrutal-input" placeholder="Jelaskan jawaban Anda atau tulis 'Uji Lisan' jika sudah melakukan tes langsung dengan Pembina..."></textarea>
                </div>
                
                <button type="submit" name="submit_sku" class="neubrutal-btn bg-black text-white w-full py-4 text-lg shadow-[6px_6px_0px_0px_rgba(255,215,0,1)]">
                    <i class="fas fa-paper-plane mr-2"></i> KIRIM PENGAJUAN
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openSkuModal(id, judul) {
    document.getElementById('modalId').value = id;
    document.getElementById('modalMateri').innerText = judul;
    document.getElementById('skuModal').classList.remove('hidden');
    document.getElementById('skuModal').classList.add('flex');
}
function closeSkuModal() {
    document.getElementById('skuModal').classList.remove('flex');
    document.getElementById('skuModal').classList.add('hidden');
}
</script>

<?php require_once '../includes/footer.php'; ?>

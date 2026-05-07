<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';
if (!isPembina()) redirect('../../login.php');

$pageTitle = 'Penilaian Anggota';
require_once '../includes/header.php';

$success = $error = '';

// Handle Penilaian Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = (int)$_POST['siswa_id'];
    $scores = $_POST['nilai'] ?? []; 

    foreach ($scores as $kat_id => $angka) {
        $angka = (float)$angka;
        
        // Klasifikasi ABCD
        if ($angka >= 85) $huruf = 'A';
        elseif ($angka >= 75) $huruf = 'B';
        elseif ($angka >= 60) $huruf = 'C';
        else $huruf = 'D';

        // Check existing
        $check = $conn->query("SELECT id FROM nilai_absensi WHERE siswa_id = $siswa_id AND kategori_id = $kat_id");
        if ($check && $check->num_rows > 0) {
            $conn->query("UPDATE nilai_absensi SET nilai_angka = $angka, nilai_huruf = '$huruf' WHERE siswa_id = $siswa_id AND kategori_id = $kat_id");
        } else {
            $conn->query("INSERT INTO nilai_absensi (siswa_id, kategori_id, nilai_angka, nilai_huruf) VALUES ($siswa_id, $kat_id, $angka, '$huruf')");
        }
    }
    $success = "Penilaian anggota berhasil disimpan!";
}

// Fetch Categories & Active Students
$categories = $conn->query("SELECT * FROM kategori_nilai ORDER BY id ASC");
$students = $conn->query("SELECT * FROM siswa WHERE status='aktif' ORDER BY kelas ASC, nama ASC");
?>

<?php if($success): ?>
<div class="neubrutal-card bg-green-400 p-6 mb-8 flex items-center gap-4 font-black uppercase italic shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] animate-fade-down">
    <div class="w-12 h-12 bg-white border-4 border-black flex items-center justify-center text-2xl">
        <i class="fas fa-check"></i>
    </div>
    <div>
        <p class="text-lg"><?= $success ?></p>
        <p class="text-[10px] opacity-70 tracking-widest">Data nilai telah diperbarui ke sistem.</p>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start mb-20">
    <!-- Form Side -->
    <div class="neubrutal-card bg-white p-8">
        <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-8">
            <h3 class="text-xl font-black uppercase italic"><i class="fas fa-edit mr-3 text-pramuka-yellow"></i> Input Nilai</h3>
        </div>
        
        <form method="POST" class="space-y-8">
            <div class="space-y-2">
                <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Pilih Anggota Siswa</label>
                <select name="siswa_id" required class="neubrutal-input bg-gray-50">
                    <option value="">-- CARI NAMA SISWA --</option>
                    <?php while($s = $students->fetch_assoc()): ?>
                        <option value="<?= $s['id'] ?>">[<?= strtoupper($s['kelas']) ?>] <?= htmlspecialchars($s['nama']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="neubrutal-card bg-pramuka-krem p-6 border-dashed border-4">
                <h4 class="text-xs font-black uppercase tracking-widest mb-6 border-b-2 border-black/10 pb-2">Penilaian Kategori (0-100)</h4>
                <div class="space-y-6">
                    <?php 
                    $categories->data_seek(0);
                    while($c = $categories->fetch_assoc()): 
                    ?>
                    <div class="flex items-center justify-between group">
                        <label class="font-black uppercase italic text-xs tracking-tight text-gray-600 group-hover:text-black transition-colors"><?= $c['nama_kategori'] ?></label>
                        <input type="number" name="nilai[<?= $c['id'] ?>]" min="0" max="100" required placeholder="0" class="w-20 text-center border-4 border-black p-2 font-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus:bg-pramuka-yellow focus:outline-none transition-all">
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <button type="submit" class="neubrutal-btn bg-black text-white w-full py-4 shadow-[6px_6px_0px_0px_rgba(255,215,0,1)]">
                <i class="fas fa-save mr-2"></i> SIMPAN NILAI
            </button>
        </form>
    </div>

    <!-- Summary Side -->
    <div class="lg:col-span-2 neubrutal-card bg-white overflow-hidden">
        <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
            <h3 class="text-xl font-black uppercase italic"><i class="fas fa-award mr-3 text-pramuka-brown"></i> Rekapitulasi Nilai</h3>
            <span class="badge badge-yellow italic font-black text-[10px]">Predikat Terbaru</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-none m-0">
                <thead>
                    <tr class="bg-black text-white text-[10px]">
                        <th class="p-4 text-left border-r-4 border-white/20">IDENTITAS SISWA</th>
                        <th class="p-4 text-left border-r-4 border-white/20">KATEGORI NILAI</th>
                        <th class="p-4 text-center border-r-4 border-white/20">SKOR</th>
                        <th class="p-4 text-center">PREDIKAT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rekap = $conn->query("
                        SELECT na.*, s.nama, s.kelas, kn.nama_kategori 
                        FROM nilai_absensi na 
                        JOIN siswa s ON na.siswa_id = s.id 
                        JOIN kategori_nilai kn ON na.kategori_id = kn.id 
                        ORDER BY s.kelas ASC, s.nama ASC, kn.id ASC
                    ");
                    if ($rekap && $rekap->num_rows > 0):
                        while($r = $rekap->fetch_assoc()):
                            $grade_class = 'bg-green-400';
                            if ($r['nilai_huruf'] == 'B') $grade_class = 'bg-blue-400';
                            if ($r['nilai_huruf'] == 'C') $grade_class = 'bg-pramuka-yellow';
                            if ($r['nilai_huruf'] == 'D') $grade_class = 'bg-pramuka-red text-white';
                    ?>
                    <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                        <td class="p-4 border-r-4 border-black">
                            <div class="font-black uppercase text-sm italic leading-none"><?= htmlspecialchars($r['nama']) ?></div>
                            <div class="text-[9px] font-bold text-gray-500 uppercase mt-1 tracking-widest"><?= $r['kelas'] ?></div>
                        </td>
                        <td class="p-4 border-r-4 border-black">
                            <span class="font-bold text-xs uppercase text-gray-600"><?= htmlspecialchars($r['nama_kategori']) ?></span>
                        </td>
                        <td class="p-4 border-r-4 border-black text-center font-black text-lg italic text-pramuka-emerald">
                            <?= $r['nilai_angka'] ?>
                        </td>
                        <td class="p-4 text-center">
                            <div class="w-10 h-10 <?= $grade_class ?> border-4 border-black flex items-center justify-center mx-auto font-black text-lg shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] rotate-3">
                                <?= $r['nilai_huruf'] ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center gap-4 text-gray-300">
                                <i class="fas fa-layer-group text-6xl opacity-40"></i>
                                <p class="font-black uppercase tracking-widest italic text-xs">Belum ada data penilaian.</p>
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

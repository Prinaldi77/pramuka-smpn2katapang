<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';
if (!isSiswa()) redirect('../../login.php');

$pageTitle = 'Riwayat Absensi Anda';
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];
$absensi = $conn->query("SELECT a.*, ag.judul as agenda_judul 
                        FROM absensi a 
                        LEFT JOIN agenda_absensi ag ON a.agenda_id = ag.id 
                        WHERE a.siswa_id=$user_id 
                        ORDER BY a.created_at DESC");
?>

<div class="neubrutal-card bg-white overflow-hidden mb-12">
    <div class="p-6 border-b-4 border-black bg-pramuka-emerald text-white flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-history mr-3"></i> Log Kehadiran Saya</h3>
        <span class="badge bg-white text-black border-2 border-black font-black italic"><?= $absensi->num_rows ?> Sesi</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white text-xs">
                    <th class="p-4 text-left border-r-4 border-white/20">TANGGAL</th>
                    <th class="p-4 text-left border-r-4 border-white/20">AGENDA / KEGIATAN</th>
                    <th class="p-4 text-center border-r-4 border-white/20">WAKTU PIN</th>
                    <th class="p-4 text-center border-r-4 border-white/20">STATUS</th>
                    <th class="p-4 text-center">LOKASI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($absensi && $absensi->num_rows > 0): while($a = $absensi->fetch_assoc()): ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black">
                        <div class="font-black uppercase text-sm italic"><?= date('d M Y', strtotime($a['created_at'])) ?></div>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <div class="font-bold text-sm text-gray-800"><?= htmlspecialchars($a['agenda_judul'] ?? 'Agenda Umum') ?></div>
                    </td>
                    <td class="p-4 border-r-4 border-black text-center font-black text-pramuka-emerald italic">
                        <?= date('H:i:s', strtotime($a['created_at'])) ?>
                    </td>
                    <td class="p-4 border-r-4 border-black text-center">
                        <span class="badge badge-green shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] uppercase italic font-black">Hadir</span>
                    </td>
                    <td class="p-4 text-center">
                        <a href="https://www.google.com/maps?q=<?= $a['latitude'] ?>,<?= $a['longitude'] ?>" target="_blank" class="neubrutal-btn-sm bg-white hover:bg-pramuka-yellow inline-flex items-center gap-2 text-[10px] shadow-[3px_3px_0px_0px_rgba(0,0,0,1)]">
                            <i class="fas fa-map-location-dot"></i> PETA
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-300">
                            <i class="fas fa-calendar-xmark text-6xl opacity-50"></i>
                            <p class="font-black uppercase tracking-widest italic text-xs">Belum ada riwayat kehadiran.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

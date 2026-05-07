<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';

$filter_tgl = sanitize($conn, $_GET['tgl'] ?? date('Y-m-d'));
$filter_kelas = sanitize($conn, $_GET['kelas'] ?? '');

// Handle Export CSV (HARUS DI ATAS HEADER)
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=presensi_pramuka_'. $filter_tgl .'.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['No', 'NISN', 'Nama', 'Kelas', 'Agenda', 'Waktu', 'Status', 'Jarak (m)']);
    
    $where = "WHERE DATE(a.created_at) = '$filter_tgl'";
    if ($filter_kelas) $where .= " AND s.kelas LIKE '%$filter_kelas%'";
    
    $query = $conn->query("SELECT a.*, s.nama, s.nisn, s.kelas, ag.judul as agenda_judul 
                           FROM absensi a 
                           JOIN siswa s ON a.siswa_id = s.id 
                           LEFT JOIN agenda_absensi ag ON a.agenda_id = ag.id
                           $where ORDER BY a.created_at ASC");
    $i = 1;
    $lat_s = (float)($profil['lat_sekolah'] ?? 0);
    $lng_s = (float)($profil['lng_sekolah'] ?? 0);

    while ($row = $query->fetch_assoc()) {
        $dist = calculateDistance($row['latitude'], $row['longitude'], $lat_s, $lng_s);
        fputcsv($output, [
            $i++, 
            $row['nisn'], 
            $row['nama'], 
            $row['kelas'], 
            $row['agenda_judul'] ?? 'Agenda Umum',
            date('H:i:s', strtotime($row['created_at'])), 
            strtoupper($row['status'] ?? 'Hadir'), 
            round($dist)
        ]);
    }
    fclose($output);
    exit();
}

$pageTitle = 'Monitoring Presensi';
require_once '../includes/header.php';
?>

<?php
// Main Query
$where = "WHERE DATE(a.created_at) = '$filter_tgl'";
if ($filter_kelas) $where .= " AND s.kelas LIKE '%$filter_kelas%'";
$absensi = $conn->query("SELECT a.*, s.nama, s.kelas, ag.judul as agenda_judul 
                        FROM absensi a 
                        JOIN siswa s ON a.siswa_id = s.id 
                        LEFT JOIN agenda_absensi ag ON a.agenda_id = ag.id
                        $where ORDER BY a.created_at DESC");
?>

<div class="neubrutal-card bg-white p-8 mb-12">
    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-8">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-filter mr-3 text-pramuka-yellow"></i> Filter Laporan</h3>
        <span class="bg-black text-white px-4 py-1 text-[10px] font-black uppercase tracking-widest italic">Monitoring Presensi</span>
    </div>
    
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
        <div class="space-y-2">
            <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Tanggal Kegiatan</label>
            <input type="date" name="tgl" value="<?= $filter_tgl ?>" class="neubrutal-input">
        </div>
        <div class="space-y-2 md:col-span-2">
            <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500">Kelas / Regu</label>
            <input type="text" name="kelas" value="<?= htmlspecialchars($filter_kelas) ?>" placeholder="Tulis kelas untuk menyaring..." class="neubrutal-input">
        </div>
        <div class="flex gap-4">
            <button type="submit" class="neubrutal-btn bg-pramuka-emerald text-white flex-1 py-3 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <i class="fas fa-search"></i>
            </button>
            <a href="?export=csv&tgl=<?= $filter_tgl ?>&kelas=<?= $filter_kelas ?>" class="neubrutal-btn bg-white flex-1 py-3 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]" title="Export ke Excel/CSV">
                <i class="fas fa-file-csv text-xl"></i>
            </a>
        </div>
    </form>
</div>

<div class="neubrutal-card bg-white overflow-hidden">
    <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
        <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-list-check mr-3 text-pramuka-brown"></i> Kehadiran Siswa - <?= date('d M Y', strtotime($filter_tgl)) ?></h3>
        <span class="badge badge-yellow"><?= $absensi->num_rows ?> Terdata</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-none m-0">
            <thead>
                <tr class="bg-black text-white text-xs">
                    <th class="p-4 text-left border-r-4 border-white/20">WAKTU</th>
                    <th class="p-4 text-left border-r-4 border-white/20">IDENTITAS SISWA</th>
                    <th class="p-4 text-left border-r-4 border-white/20">AGENDA KEGIATAN</th>
                    <th class="p-4 text-center border-r-4 border-white/20">VERIFIKASI LOKASI</th>
                    <th class="p-4 text-center">STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($absensi && $absensi->num_rows > 0): while($a = $absensi->fetch_assoc()): 
                    $dist_text = '-';
                    $dist_val = 0;
                    $lat_s = (float)($profil['lat_sekolah'] ?? 0);
                    $lng_s = (float)($profil['lng_sekolah'] ?? 0);
                    
                    if($a['latitude'] && $a['longitude']) {
                        $dist_val = calculateDistance($a['latitude'], $a['longitude'], $lat_s, $lng_s);
                        $dist_text = round($dist_val) . ' m';
                    }
                    $max_radius = (int)($profil['radius_absen'] ?? 100);
                    $is_valid = ($dist_val <= $max_radius);
                ?>
                <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                    <td class="p-4 border-r-4 border-black font-black text-pramuka-emerald text-lg italic"><?= date('H:i', strtotime($a['created_at'])) ?></td>
                    <td class="p-4 border-r-4 border-black">
                        <div class="font-black uppercase text-sm italic"><?= htmlspecialchars($a['nama']) ?></div>
                        <div class="text-[10px] font-bold text-gray-500 uppercase mt-1 tracking-widest"><?= htmlspecialchars($a['kelas']) ?></div>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <span class="inline-block bg-white border-2 border-black px-3 py-1 text-[10px] font-black uppercase italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                            <?= htmlspecialchars($a['agenda_judul'] ?? 'Agenda Umum') ?>
                        </span>
                    </td>
                    <td class="p-4 border-r-4 border-black">
                        <a href="https://www.google.com/maps?q=<?= $a['latitude'] ?>,<?= $a['longitude'] ?>" target="_blank" class="flex items-center gap-3 justify-center group">
                            <div class="w-10 h-10 <?= $is_valid ? 'bg-green-400' : 'bg-pramuka-red text-white' ?> border-2 border-black flex items-center justify-center shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] group-hover:scale-110 transition-transform">
                                <i class="fas fa-location-dot"></i>
                            </div>
                            <div class="text-left">
                                <div class="text-xs font-black italic"><?= $dist_text ?></div>
                                <div class="text-[8px] font-black uppercase <?= $is_valid ? 'text-green-600' : 'text-pramuka-red' ?>"><?= $is_valid ? 'Valid' : 'Luar Jangkauan' ?></div>
                            </div>
                        </a>
                    </td>
                    <td class="p-4 text-center">
                        <span class="badge badge-green shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">HADIR</span>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" class="p-24 text-center">
                        <div class="flex flex-col items-center gap-4 text-gray-300">
                            <i class="fas fa-calendar-xmark text-7xl opacity-50"></i>
                            <p class="font-black uppercase tracking-widest italic text-sm">Tidak ada data kehadiran ditemukan.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


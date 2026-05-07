<?php
$pageTitle = 'Ikhtisar Panel Pembina';
require_once 'includes/header.php';

// Safe Stats Querying
function getStatCount($conn, $query) {
    $res = $conn->query($query);
    if ($res && $res->num_rows > 0) {
        $data = $res->fetch_assoc();
        return $data['c'] ?? 0;
    }
    return 0;
}

$jml_siswa = getStatCount($conn, "SELECT COUNT(*) as c FROM siswa");
$absen_hari_ini = getStatCount($conn, "SELECT COUNT(*) as c FROM absensi WHERE DATE(created_at) = CURDATE()");
$sku_pending = getStatCount($conn, "SELECT COUNT(*) as c FROM sku_progress WHERE status='pending'");
$total_kegiatan = getStatCount($conn, "SELECT COUNT(*) as c FROM agenda_absensi");

// Data for Chart (Last 7 Days Attendance)
$chart_labels = [];
$chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('d M', strtotime($date));
    $count = getStatCount($conn, "SELECT COUNT(*) as c FROM absensi WHERE DATE(created_at) = '$date'");
    $chart_data[] = $count;
}
?>

<!-- Welcome Section -->
<div class="neubrutal-card bg-pramuka-emerald text-white p-10 mb-12 rotate-[-1deg]">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div class="space-y-6">
            <h2 class="text-4xl font-black uppercase italic tracking-tighter">Halo, Kak <?= explode(' ', $user['nama'])[0] ?>! 👋</h2>
            <p class="font-bold text-lg italic opacity-90 border-l-4 border-white pl-4">
                Anda memiliki <span class="bg-white text-black px-2 border-2 border-black"><?= $sku_pending ?></span> permintaan verifikasi SKU yang menunggu tinjauan Anda hari ini.
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="pages/sku.php" class="neubrutal-btn bg-white text-black text-sm">Verifikasi SKU <i class="fas fa-check-double ml-2"></i></a>
                <a href="pages/agenda.php" class="neubrutal-btn bg-black text-white text-sm">Buat Agenda <i class="fas fa-calendar-plus ml-2"></i></a>
            </div>
        </div>
        <div class="hidden md:flex justify-end">
            <i class="fas fa-shield-heart text-[180px] opacity-20 transform rotate-12"></i>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    <div class="neubrutal-card p-8 bg-white hover:-translate-y-1">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-pramuka-yellow border-4 border-black flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h4 class="text-4xl font-black italic tracking-tighter"><?= $jml_siswa ?></h4>
                <p class="font-black uppercase text-[10px] tracking-widest text-gray-500">Total Siswa</p>
            </div>
        </div>
    </div>
    <div class="neubrutal-card p-8 bg-white hover:-translate-y-1">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-blue-400 border-4 border-black flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <h4 class="text-4xl font-black italic tracking-tighter"><?= $absen_hari_ini ?></h4>
                <p class="font-black uppercase text-[10px] tracking-widest text-gray-500">Absen Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="neubrutal-card p-8 bg-white hover:-translate-y-1">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-pramuka-red text-white border-4 border-black flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <h4 class="text-4xl font-black italic tracking-tighter"><?= $sku_pending ?></h4>
                <p class="font-black uppercase text-[10px] tracking-widest text-gray-500">Pending SKU</p>
            </div>
        </div>
    </div>
    <div class="neubrutal-card p-8 bg-white hover:-translate-y-1">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-pramuka-brown text-white border-4 border-black flex items-center justify-center text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <h4 class="text-4xl font-black italic tracking-tighter"><?= $total_kegiatan ?></h4>
                <p class="font-black uppercase text-[10px] tracking-widest text-gray-500">Total Agenda</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Attendance Chart -->
    <div class="lg:col-span-2 neubrutal-card bg-white p-8">
        <div class="mb-8 flex justify-between items-center border-b-4 border-black pb-4">
            <h3 class="text-xl font-black uppercase italic tracking-tight">Tren Kehadiran (7 Hari Terakhir)</h3>
            <i class="fas fa-chart-line text-2xl"></i>
        </div>
        <div class="h-[350px]">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>

    <!-- Recent Logs -->
    <div class="neubrutal-card bg-white flex flex-col">
        <div class="p-6 border-b-4 border-black flex justify-between items-center bg-pramuka-krem">
            <h3 class="font-black uppercase italic text-sm">Log Absensi Terbaru</h3>
            <a href="pages/absensi.php" class="neubrutal-btn-sm bg-white text-[9px] px-2 py-1">LIHAT SEMUA</a>
        </div>
        <div class="flex-1 overflow-y-auto max-h-[400px]">
            <?php
            $absen = $conn->query("SELECT absensi.*, siswa.nama FROM absensi JOIN siswa ON absensi.siswa_id = siswa.id ORDER BY absensi.created_at DESC LIMIT 8");
            if ($absen && $absen->num_rows > 0):
                while ($a = $absen->fetch_assoc()):
            ?>
            <div class="p-6 border-b-2 border-black flex items-center gap-4 hover:bg-pramuka-yellow/10 transition-colors">
                <div class="w-10 h-10 bg-black text-white border-2 border-black flex items-center justify-center font-black uppercase shadow-[2px_2px_0px_0px_rgba(16,185,129,1)]">
                    <?= strtoupper(substr($a['nama'], 0, 1)) ?>
                </div>
                <div class="flex-1">
                    <p class="font-black uppercase italic text-xs leading-tight"><?= htmlspecialchars($a['nama']) ?></p>
                    <span class="text-[10px] font-bold text-gray-400 italic"><?= date('H:i', strtotime($a['created_at'])) ?> • <?= date('d M', strtotime($a['created_at'])) ?></span>
                </div>
                <span class="bg-green-400 border-2 border-black px-2 py-0.5 text-[8px] font-black shadow-[1px_1px_0px_0px_rgba(0,0,0,1)]">HADIR</span>
            </div>
            <?php endwhile; else: ?>
            <div class="p-12 text-center space-y-4 italic text-gray-400 font-bold uppercase text-xs">
                <i class="fas fa-inbox text-4xl opacity-10 block mx-auto"></i>
                Belum ada data.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('attendanceChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Siswa Hadir',
            data: <?= json_encode($chart_data) ?>,
            borderColor: '#000000',
            backgroundColor: '#10b981',
            borderWidth: 5,
            fill: false,
            tension: 0,
            pointBackgroundColor: '#FFD700',
            pointBorderColor: '#000000',
            pointBorderWidth: 3,
            pointRadius: 6,
            pointHoverRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#000',
                titleFont: { family: 'Lexend', size: 14, weight: '900' },
                bodyFont: { family: 'Lexend', size: 14, weight: '700' },
                cornerRadius: 0
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#000', lineWidth: 1 },
                ticks: { font: { family: 'Lexend', weight: '900' }, stepSize: 1, color: '#000' }
            },
            x: {
                grid: { display: false },
                ticks: { font: { family: 'Lexend', weight: '900' }, color: '#000' }
            }
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

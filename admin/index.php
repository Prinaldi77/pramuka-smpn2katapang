<?php
$pageTitle = 'Pusat Kendali Admin';
require_once 'includes/header.php';

// Helper to get count safely
function getStatCount($conn, $table, $where = "") {
    $sql = "SELECT COUNT(*) as c FROM $table $where";
    $res = $conn->query($sql);
    return ($res) ? $res->fetch_assoc()['c'] : 0;
}

$counts = [
    'siswa'    => getStatCount($conn, 'siswa'),
    'pembina'  => getStatCount($conn, 'pembina'),
    'pengurus' => getStatCount($conn, 'pengurus'),
    'radius'   => $profil['radius_absen'] ?? 100,
];

// Data for Chart: Siswa per Kelas
$kelas_query = $conn->query("SELECT kelas, COUNT(*) as jml FROM siswa GROUP BY kelas ORDER BY jml DESC LIMIT 5");
$labels = []; $data_siswa = [];
while($r = $kelas_query->fetch_assoc()) {
    $labels[] = $r['kelas'] ?: 'Tanpa Kelas';
    $data_siswa[] = $r['jml'];
}
?>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    <div class="neubrutal-card p-8 bg-pramuka-yellow relative overflow-hidden group hover:-translate-y-1">
        <div class="relative z-10">
            <h4 class="text-5xl font-black mb-2 tracking-tighter"><?= $counts['siswa'] ?></h4>
            <span class="font-black uppercase tracking-widest text-xs">Total Siswa</span>
        </div>
        <i class="fas fa-users text-7xl absolute bottom-[-10px] right-[-10px] opacity-20 transform -rotate-12 transition-transform group-hover:rotate-0"></i>
    </div>
    
    <div class="neubrutal-card p-8 bg-pramuka-emerald text-white relative overflow-hidden group hover:-translate-y-1">
        <div class="relative z-10">
            <h4 class="text-5xl font-black mb-2 tracking-tighter"><?= $counts['pembina'] ?></h4>
            <span class="font-black uppercase tracking-widest text-xs">Total Pembina</span>
        </div>
        <i class="fas fa-user-shield text-7xl absolute bottom-[-10px] right-[-10px] opacity-20 transform -rotate-12 transition-transform group-hover:rotate-0"></i>
    </div>

    <div class="neubrutal-card p-8 bg-blue-400 relative overflow-hidden group hover:-translate-y-1">
        <div class="relative z-10">
            <h4 class="text-5xl font-black mb-2 tracking-tighter"><?= $counts['pengurus'] ?></h4>
            <span class="font-black uppercase tracking-widest text-xs">Total Pengurus</span>
        </div>
        <i class="fas fa-sitemap text-7xl absolute bottom-[-10px] right-[-10px] opacity-20 transform -rotate-12 transition-transform group-hover:rotate-0"></i>
    </div>

    <div class="neubrutal-card p-8 bg-pramuka-red text-white relative overflow-hidden group hover:-translate-y-1">
        <div class="relative z-10">
            <h4 class="text-5xl font-black mb-2 tracking-tighter"><?= $counts['radius'] ?>m</h4>
            <span class="font-black uppercase tracking-widest text-xs">Radius Absensi</span>
        </div>
        <i class="fas fa-location-crosshairs text-7xl absolute bottom-[-10px] right-[-10px] opacity-20 transform -rotate-12 transition-transform group-hover:rotate-0"></i>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <!-- Chart: Sebaran Siswa -->
    <div class="lg:col-span-2 neubrutal-card bg-white p-8">
        <div class="mb-8 flex justify-between items-center border-b-4 border-black pb-4">
            <h3 class="text-xl font-black uppercase tracking-tight italic">Sebaran Siswa per Kelas</h3>
            <i class="fas fa-chart-pie text-2xl"></i>
        </div>
        <div class="h-[350px]">
            <canvas id="chartSiswa"></canvas>
        </div>
    </div>

    <!-- Quick Actions & Info -->
    <div class="space-y-8">
        <div class="neubrutal-card bg-white p-8 border-l-[12px] border-black">
            <h3 class="text-lg font-black uppercase border-b-4 border-black pb-2 mb-6 italic">Akses Cepat</h3>
            <div class="grid grid-cols-1 gap-4">
                <a href="pages/siswa.php" class="neubrutal-btn bg-pramuka-yellow text-left flex items-center gap-4 py-3">
                    <i class="fas fa-user-graduate w-6 text-center"></i> <span>Kelola Siswa</span>
                </a>
                <a href="pages/pembina.php" class="neubrutal-btn bg-pramuka-emerald text-white text-left flex items-center gap-4 py-3">
                    <i class="fas fa-chalkboard-user w-6 text-center"></i> <span>Kelola Pembina</span>
                </a>
                <a href="pages/pengurus.php" class="neubrutal-btn bg-blue-400 text-left flex items-center gap-4 py-3">
                    <i class="fas fa-id-card w-6 text-center"></i> <span>Data Pengurus</span>
                </a>
                <a href="pages/absensi.php" class="neubrutal-btn bg-pramuka-red text-white text-left flex items-center gap-4 py-3">
                    <i class="fas fa-map-location-dot w-6 text-center"></i> <span>Konfigurasi Peta</span>
                </a>
            </div>
        </div>

        <div class="neubrutal-card bg-white p-8">
            <h3 class="text-lg font-black uppercase border-b-4 border-black pb-2 mb-4 italic">Log Sistem</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-3 font-bold text-xs uppercase">
                    <i class="fas fa-circle-check text-green-500"></i> Database Terhubung
                </div>
                <div class="flex items-center gap-3 font-bold text-xs uppercase">
                    <i class="fas fa-circle-check text-green-500"></i> GPS API Aktif
                </div>
                <div class="flex items-center gap-3 font-bold text-xs uppercase">
                    <i class="fas fa-circle-check text-green-500"></i> Mode Modern Aktif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const ctxSiswa = document.getElementById('chartSiswa').getContext('2d');
new Chart(ctxSiswa, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Jumlah Siswa',
            data: <?= json_encode($data_siswa) ?>,
            backgroundColor: ['#FFD700', '#10b981', '#3b82f6', '#ef4444', '#78350f'],
            borderColor: '#000000',
            borderWidth: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { display: false }
        },
        scales: { 
            y: { 
                beginAtZero: true, 
                ticks: { font: { family: 'Lexend', weight: '900' }, color: '#000' },
                grid: { color: '#000', lineWidth: 1 }
            },
            x: {
                ticks: { font: { family: 'Lexend', weight: '900' }, color: '#000' },
                grid: { display: false }
            }
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

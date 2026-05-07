<?php
$pageTitle = 'Dashboard Siswa';
require_once 'includes/header.php';

// Stats logic
$jml_absen = $conn->query("SELECT COUNT(*) as c FROM absensi WHERE siswa_id=$user_id")->fetch_assoc()['c'];

// SKU Dinamis
$sk_approved = $conn->query("SELECT COUNT(*) as c FROM sku_progress WHERE siswa_id=$user_id AND status='approved'")->fetch_assoc()['c'];

// Hitung Total Poin SKU
$poin_query = $conn->query("SELECT SUM(m.poin) as total FROM sku_progress sk 
                           JOIN sku_materi m ON sk.materi_id = m.id 
                           WHERE sk.siswa_id=$user_id AND sk.status='approved'");
$poin_aktif = $poin_query->fetch_assoc()['total'] ?? 0;
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-8 md:mb-12">
    <div class="neubrutal-card p-6 md:p-8 bg-white flex items-center gap-4 md:gap-6 group hover:-translate-y-1">
        <div class="w-12 h-12 md:w-16 md:h-16 bg-pramuka-yellow border-4 border-black flex items-center justify-center text-2xl md:text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] group-hover:rotate-6 transition-transform">
            <i class="fas fa-fingerprint"></i>
        </div>
        <div>
            <h4 class="text-3xl md:text-4xl font-black italic tracking-tighter"><?= $jml_absen ?></h4>
            <p class="font-black uppercase text-[10px] tracking-widest text-gray-500">Total Presensi</p>
        </div>
    </div>
    <div class="neubrutal-card p-6 md:p-8 bg-pramuka-emerald text-white flex items-center gap-4 md:gap-6 group hover:-translate-y-1">
        <div class="w-12 h-12 md:w-16 md:h-16 bg-white text-black border-4 border-black flex items-center justify-center text-2xl md:text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] group-hover:rotate-6 transition-transform">
            <i class="fas fa-check-double"></i>
        </div>
        <div>
            <h4 class="text-3xl md:text-4xl font-black italic tracking-tighter"><?= $sk_approved ?></h4>
            <p class="font-black uppercase text-[10px] tracking-widest text-white/80">SKU Lulus</p>
        </div>
    </div>
    <div class="neubrutal-card p-6 md:p-8 bg-blue-400 flex items-center gap-4 md:gap-6 group hover:-translate-y-1">
        <div class="w-12 h-12 md:w-16 md:h-16 bg-white border-4 border-black flex items-center justify-center text-2xl md:text-3xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] group-hover:rotate-6 transition-transform">
            <i class="fas fa-star text-pramuka-yellow"></i>
        </div>
        <div>
            <h4 class="text-3xl md:text-4xl font-black italic tracking-tighter"><?= $poin_aktif ?></h4>
            <p class="font-black uppercase text-[10px] tracking-widest text-gray-800">Poin SKU</p>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-12 items-start">
    <!-- Presensi Section -->
    <div class="lg:col-span-2 neubrutal-card bg-white overflow-hidden">
        <div class="p-6 md:p-8 border-b-4 border-black flex flex-col sm:flex-row justify-between items-center gap-4 bg-pramuka-krem">
            <h3 class="text-xl md:text-2xl font-black uppercase italic tracking-tight text-center sm:text-left">Presensi Kehadiran (GPS)</h3>
            <span id="digital-clock" class="bg-black text-white px-4 py-1 font-black italic text-lg md:text-xl border-2 border-black shadow-[4px_4px_0px_0px_rgba(255,215,0,1)]">00:00:00</span>
        </div>
        <div class="p-6 md:p-8">
            <?php if (isset($_GET['success'])): ?>
                <div class="neubrutal-card bg-green-400 p-6 mb-8 flex items-center gap-4 font-black uppercase italic animate-fade-down shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                    <div class="w-12 h-12 bg-white border-4 border-black flex items-center justify-center text-2xl">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <p class="text-lg">Absensi Berhasil!</p>
                        <p class="text-[10px] opacity-70">Data kehadiran Anda telah aman tersimpan.</p>
                    </div>
                </div>
            <?php endif; ?>
            <?php
            $now_time = date('H:i:s');
            $now_date = date('Y-m-d');
            $active_agenda = $conn->query("SELECT * FROM agenda_absensi 
                                         WHERE tanggal = '$now_date' 
                                         AND '$now_time' BETWEEN jam_mulai AND jam_selesai 
                                         LIMIT 1")->fetch_assoc();
            
            $already_absent = false;
            if ($active_agenda) {
                $a_id = $active_agenda['id'];
                $check = $conn->query("SELECT id FROM absensi WHERE siswa_id=$user_id AND agenda_id=$a_id");
                if ($check->num_rows > 0) $already_absent = true;
            }

            if ($active_agenda):
                if ($already_absent):
            ?>
                <div class="text-center py-12 space-y-6">
                    <div class="w-24 h-24 bg-green-400 border-4 border-black flex items-center justify-center mx-auto text-5xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] rotate-6">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="space-y-2">
                        <h4 class="text-3xl font-black uppercase italic tracking-tight">Absensi Selesai!</h4>
                        <p class="font-bold text-gray-500 italic">Kehadiran Anda di agenda <span class="text-black underline decoration-pramuka-yellow decoration-4"><?= $active_agenda['judul'] ?></span> telah tercatat secara sah.</p>
                    </div>
                </div>
            <?php else: ?>
                <div id="absensi-container" class="space-y-10">
                    <div class="neubrutal-card bg-pramuka-purple text-white p-6 relative overflow-hidden">
                        <span class="bg-white text-black px-3 py-0.5 border-2 border-black font-black uppercase text-[10px] italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] mb-2 inline-block">Agenda Aktif</span>
                        <h4 class="text-2xl font-black uppercase italic tracking-tight"><?= htmlspecialchars($active_agenda['judul']) ?></h4>
                        <i class="fas fa-bullhorn absolute top-[-10px] right-[-10px] text-8xl opacity-10 transform -rotate-12"></i>
                    </div>

                    <div class="neubrutal-card bg-pramuka-krem p-10 border-dashed border-4 border-black text-center space-y-6">
                        <i class="fas fa-map-marked-alt text-6xl text-gray-300 transform group-hover:scale-110 transition-transform"></i>
                        <div class="space-y-2">
                            <p id="location-status" class="text-xl font-black uppercase italic tracking-tight">Mendeteksi GPS...</p>
                            <p id="distance-info" class="font-bold text-xs text-gray-400 italic uppercase tracking-widest"></p>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-6 pt-6">
                        <form id="form-absen" method="POST" action="process_absen.php" class="flex-1">
                            <input type="hidden" name="agenda_id" value="<?= $active_agenda['id'] ?>">
                            <input type="hidden" name="lat" id="inp-lat">
                            <input type="hidden" name="lng" id="inp-lng">
                            <button type="submit" id="btn-absen" class="neubrutal-btn bg-pramuka-emerald w-full py-4 text-lg opacity-50 pointer-events-none">
                                <i class="fas fa-fingerprint"></i> Kirim Presensi
                            </button>
                        </form>
                        <button onclick="getLocation()" class="neubrutal-btn bg-white hover:bg-pramuka-yellow px-8 py-4">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            <?php else: ?>
                <div class="neubrutal-card bg-pramuka-red text-white p-12 text-center space-y-6">
                    <i class="fas fa-calendar-times text-7xl opacity-20 transform -rotate-12"></i>
                    <div class="space-y-2">
                        <h4 class="text-3xl font-black uppercase italic tracking-tight">Tidak Ada Agenda</h4>
                        <p class="font-bold text-white/80 italic">Silakan hubungi Pembina untuk mengaktifkan agenda absensi hari ini.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="space-y-12">
        <div class="neubrutal-card bg-white flex flex-col">
            <div class="p-6 border-b-4 border-black flex justify-between items-center bg-pramuka-yellow">
                <h3 class="font-black uppercase italic text-sm">Agenda Terdekat</h3>
                <i class="fas fa-calendar-star text-lg"></i>
            </div>
            <div class="p-8 space-y-8">
                <?php
                $kegiatan = $conn->query("SELECT * FROM kegiatan WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 4");
                if ($kegiatan->num_rows > 0):
                    while ($k = $kegiatan->fetch_assoc()):
                ?>
                <div class="flex gap-6 items-center group">
                    <div class="bg-black text-white p-3 border-2 border-black text-center min-w-[65px] shadow-[3px_3px_0px_0px_rgba(255,215,0,1)] group-hover:rotate-3 transition-transform">
                        <span class="block text-2xl font-black leading-none"><?= date('d', strtotime($k['tanggal'])) ?></span>
                        <span class="block text-[8px] font-black uppercase"><?= date('M', strtotime($k['tanggal'])) ?></span>
                    </div>
                    <div class="space-y-1">
                        <h5 class="font-black uppercase italic text-xs leading-tight"><?= htmlspecialchars($k['judul']) ?></h5>
                        <span class="block text-[10px] font-bold text-gray-400"><i class="fas fa-map-marker-alt text-pramuka-red mr-1"></i> <?= htmlspecialchars($k['lokasi']) ?></span>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <p class="text-center italic font-bold text-gray-400 text-sm py-10 uppercase tracking-widest">Tidak ada agenda.</p>
                <?php endif; ?>
            </div>
            <a href="pages/kegiatan.php" class="p-4 bg-black text-white text-center font-black uppercase italic text-xs border-t-4 border-black hover:bg-pramuka-brown transition-colors">
                Lihat Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="neubrutal-card bg-pramuka-purple text-white p-8 rotate-[2deg] text-center">
            <p class="font-black italic text-xs leading-loose tracking-widest uppercase italic">"Darma Pramuka<br>Adalah Jiwa Kita"</p>
        </div>
    </aside>
</div>

<script>
    // Logic GPS & Jam
    <?php
    $target_lat = (!empty($active_agenda['latitude'])) ? (float)$active_agenda['latitude'] : (float)($profil['lat_sekolah'] ?? 0);
    $target_lng = (!empty($active_agenda['longitude'])) ? (float)$active_agenda['longitude'] : (float)($profil['lng_sekolah'] ?? 0);
    ?>
    const LAT_TARGET = <?= $target_lat ?>;
    const LNG_TARGET = <?= $target_lng ?>;
    const RADIUS_LIMIT = <?= (int)($profil['radius_absen'] ?? 100) ?>;

    function updateClock() {
        const now = new Date();
        document.getElementById('digital-clock').innerText = now.toLocaleTimeString('id-ID');
    }
    setInterval(updateClock, 1000);

    function getLocation() {
        const status = document.getElementById('location-status');
        const btn = document.getElementById('btn-absen');
        const dist = document.getElementById('distance-info');
        
        status.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> MENGUNCI POSISI...';
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('inp-lat').value = lat;
                document.getElementById('inp-lng').value = lng;
                
                const distance = calculateDist(lat, lng, LAT_TARGET, LNG_TARGET);
                
                if (distance <= RADIUS_LIMIT) {
                    status.innerHTML = '<span class="text-pramuka-emerald"><i class="fas fa-check-circle mr-2"></i> LOKASI TERVERIFIKASI</span>';
                    dist.innerText = 'JARAK: ' + Math.round(distance) + ' METER DARI TITIK ABSEN';
                    btn.classList.remove('opacity-50', 'pointer-events-none');
                } else {
                    status.innerHTML = '<span class="text-pramuka-red"><i class="fas fa-times-circle mr-2"></i> DI LUAR RADIUS</span>';
                    dist.innerText = 'JARAK: ' + Math.round(distance) + ' METER (MAKS: ' + RADIUS_LIMIT + 'M)';
                    btn.classList.add('opacity-50', 'pointer-events-none');
                }
            }, error => {
                status.innerHTML = '<span class="text-pramuka-red">GPS GAGAL DIAKSES</span>';
            });
        }
    }

    function calculateDist(lat1, lon1, lat2, lon2) {
        const R = 6371e3;
        const φ1 = lat1 * Math.PI/180;
        const φ2 = lat2 * Math.PI/180;
        const Δφ = (lat2-lat1) * Math.PI/180;
        const Δλ = (lon2-lon1) * Math.PI/180;
        const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) + Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ/2) * Math.sin(Δλ/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    window.onload = getLocation;
</script>


<?php require_once 'includes/footer.php'; ?>

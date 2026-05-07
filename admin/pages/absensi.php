<?php
$pageTitle = 'Konfigurasi Absensi GPS';
require_once '../includes/header.php';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // GPS Settings
    $lat_sekolah   = sanitize($conn, $_POST['lat_sekolah'] ?? '0');
    $lng_sekolah   = sanitize($conn, $_POST['lng_sekolah'] ?? '0');
    $radius        = (int)($_POST['radius_absen'] ?? 100);

    $existing = $conn->query("SELECT id FROM profil LIMIT 1")->fetch_assoc();
    if ($existing) {
        $sql = "UPDATE profil SET 
                lat_sekolah='$lat_sekolah',
                lng_sekolah='$lng_sekolah',
                radius_absen=$radius
                WHERE id={$existing['id']}";
        $conn->query($sql);
    } else {
        $sql = "INSERT INTO profil (lat_sekolah, lng_sekolah, radius_absen) 
                VALUES ('$lat_sekolah', '$lng_sekolah', $radius)";
        $conn->query($sql);
    }
    $success = 'Pengaturan absensi berhasil diperbarui.';
    // Refresh global profil
    $profil = $conn->query("SELECT * FROM profil LIMIT 1")->fetch_assoc();
}

$profil = $conn->query("SELECT * FROM profil LIMIT 1")->fetch_assoc() ?? [];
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

<<form method="POST">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">
        <!-- Map Picker Column -->
        <div class="lg:col-span-2">
            <div class="neubrutal-card bg-white p-6 h-full flex flex-col">
                <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
                    <h3 class="text-xl font-black uppercase italic">
                        <i class="fas fa-map-marker-alt mr-2 text-pramuka-red"></i> 
                        Titik Lokasi Utama (Sekolah)
                    </h3>
                    <span class="badge badge-yellow">Lokasi Default</span>
                </div>
                
                <div class="flex-1 min-h-[500px] relative">
                    <div id="map-picker" class="absolute inset-0 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]"></div>
                </div>

                <div class="mt-6 p-4 bg-blue-50 border-2 border-black border-dashed flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                    <p class="text-[10px] font-bold text-blue-900 uppercase italic leading-relaxed">
                        Klik pada peta atau geser pin merah untuk menentukan titik pusat sekolah. Lokasi ini digunakan otomatis jika agenda tidak memiliki lokasi kustom.
                    </p>
                </div>
            </div>
        </div>

        <!-- Settings Column -->
        <div class="space-y-8">
            <div class="neubrutal-card bg-white p-8">
                <div class="border-b-4 border-black pb-4 mb-6">
                    <h3 class="text-lg font-black uppercase italic"><i class="fas fa-satellite-dish mr-2 text-pramuka-brown"></i> Parameter GPS</h3>
                </div>
                
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500 italic">Latitude</label>
                        <input type="text" name="lat_sekolah" id="lat_sekolah" value="<?= htmlspecialchars($profil['lat_sekolah'] ?? '-6.99944') ?>" readonly class="neubrutal-input bg-gray-50 text-xs border-2 shadow-none cursor-not-allowed">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500 italic">Longitude</label>
                        <input type="text" name="lng_sekolah" id="lng_sekolah" value="<?= htmlspecialchars($profil['lng_sekolah'] ?? '107.56806') ?>" readonly class="neubrutal-input bg-gray-50 text-xs border-2 shadow-none cursor-not-allowed">
                    </div>

                    <div class="space-y-2">
                        <label class="block font-black uppercase text-[10px] tracking-widest text-gray-500 italic">Radius Absen (Meter)</label>
                        <div class="relative">
                            <input type="number" name="radius_absen" value="<?= htmlspecialchars($profil['radius_absen'] ?? 100) ?>" class="neubrutal-input text-2xl pr-16">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 font-black text-gray-300 italic">M</span>
                        </div>
                        <p class="text-[9px] font-bold text-gray-400 italic uppercase mt-2">
                            * Jarak maksimal siswa dapat melakukan absen dari titik pusat.
                        </p>
                    </div>

                    <button type="submit" class="neubrutal-btn bg-pramuka-yellow w-full py-5 text-lg shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:bg-black hover:text-white transition-all group">
                        <i class="fas fa-save mr-2 group-hover:rotate-12"></i> 
                        SIMPAN KONFIGURASI
                    </button>
                </div>
            </div>

            <div class="neubrutal-card bg-pramuka-brown text-white p-6 rotate-[-1deg]">
                <h4 class="font-black uppercase text-xs mb-2">Tips Keamanan</h4>
                <p class="text-[10px] font-bold leading-relaxed opacity-80 italic">
                    Gunakan radius 20-50 meter untuk kegiatan di dalam gedung, dan 100-200 meter untuk kegiatan lapangan agar GPS tetap akurat.
                </p>
            </div>
        </div>
    </div>
</form>


<?php require_once '../includes/footer.php'; ?>

<!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key=<?= GMAPS_API_KEY ?>&callback=initMap" async defer></script>
<script>
    let map, marker, cityCircle;
    function initMap() {
        const latInput = document.getElementById('lat_sekolah');
        const lngInput = document.getElementById('lng_sekolah');
        const radiusInput = document.getElementsByName('radius_absen')[0];
        
        let initialLat = parseFloat(latInput.value) || -6.99944;
        let initialLng = parseFloat(lngInput.value) || 107.56806;
        let initialRadius = parseInt(radiusInput.value) || 100;
        
        const pos = { lat: initialLat, lng: initialLng };

        map = new google.maps.Map(document.getElementById("map-picker"), {
            zoom: 17,
            center: pos,
            mapTypeId: 'hybrid',
            mapTypeControl: true,
            streetViewControl: false
        });

        marker = new google.maps.Marker({
            position: pos,
            map: map,
            draggable: true,
            animation: google.maps.Animation.DROP,
            title: "Lokasi Absensi"
        });

        // Visualisasi Radius
        cityCircle = new google.maps.Circle({
            strokeColor: "#FFD700",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: "#FFD700",
            fillOpacity: 0.35,
            map: map,
            center: pos,
            radius: initialRadius
        });

        marker.addListener('dragend', function() {
            const newPos = marker.getPosition();
            latInput.value = newPos.lat().toFixed(8);
            lngInput.value = newPos.lng().toFixed(8);
            cityCircle.setCenter(newPos);
        });

        map.addListener('click', function(e) {
            const clickedPos = e.latLng;
            marker.setPosition(clickedPos);
            latInput.value = clickedPos.lat().toFixed(8);
            lngInput.value = clickedPos.lng().toFixed(8);
            cityCircle.setCenter(clickedPos);
        });

        // Update radius saat input angka berubah
        radiusInput.addEventListener('input', function() {
            let r = parseInt(this.value) || 0;
            cityCircle.setRadius(r);
        });
    }
</script>


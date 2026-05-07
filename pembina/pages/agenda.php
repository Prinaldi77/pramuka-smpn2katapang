<?php
ob_start();
require_once __DIR__ . '/../../includes/config.php';

// 1. LOGIKA PEMROSESAN DATA
$success = $error = '';
$pembina_id = $_SESSION['user_id'];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM agenda_absensi WHERE id=$id AND pembina_id=$pembina_id");
    header("Location: agenda.php?success=deleted");
    exit();
}

// Handle Add Agenda
if (isset($_POST['add_agenda'])) {
    $judul   = sanitize($conn, $_POST['judul']);
    $tanggal = sanitize($conn, $_POST['tanggal']);
    $mulai   = sanitize($conn, $_POST['jam_mulai']);
    $selesai = sanitize($conn, $_POST['jam_selesai']);
    $lat     = sanitize($conn, $_POST['latitude']);
    $lng     = sanitize($conn, $_POST['longitude']);
    
    $sql = "INSERT INTO agenda_absensi (judul, tanggal, jam_mulai, jam_selesai, pembina_id, latitude, longitude) 
            VALUES ('$judul', '$tanggal', '$mulai', '$selesai', $pembina_id, '$lat', '$lng')";
            
    if($conn->query($sql)) {
        header("Location: agenda.php?success=added");
        exit();
    } else {
        $error = "Gagal membuat agenda: " . $conn->error;
    }
}

if (isset($_GET['success'])) $success = "Operasi agenda berhasil dilakukan.";

$pageTitle = 'Kelola Agenda Absensi';
require_once '../includes/header.php';

// Get lists
$agendas = $conn->query("SELECT a.*, p.nama as nama_pembina FROM agenda_absensi a JOIN pembina p ON a.pembina_id = p.id ORDER BY a.tanggal DESC, a.jam_mulai DESC");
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Form Side -->
    <div class="lg:col-span-1">
        <div class="neubrutal-card p-8 bg-white sticky top-28">
            <div class="border-b-4 border-black pb-4 mb-6">
                <h3 class="text-xl font-black uppercase italic"><i class="fas fa-calendar-plus mr-2 text-pramuka-emerald"></i> Buat Agenda</h3>
            </div>
            
            <form method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Judul Agenda</label>
                    <input type="text" name="judul" placeholder="Misal: Latihan Rutin Penggalang" required class="neubrutal-input shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                </div>
                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Tanggal</label>
                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required class="neubrutal-input shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Jam Mulai</label>
                        <input type="time" name="jam_mulai" required class="neubrutal-input shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                    </div>
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Jam Selesai</label>
                        <input type="time" name="jam_selesai" required class="neubrutal-input shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block font-black uppercase text-xs tracking-widest text-gray-500">Titik Lokasi Absen (Opsional)</label>
                    <div id="map-picker" style="height: 250px; border: 4px solid black; margin-bottom: 10px;" class="shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]"></div>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="latitude" id="lat" placeholder="Latitude" readonly class="neubrutal-input text-xs bg-gray-50">
                        <input type="text" name="longitude" id="lng" placeholder="Longitude" readonly class="neubrutal-input text-xs bg-gray-50">
                    </div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase mt-1 italic">* Klik pada peta untuk menentukan lokasi. Kosongkan jika ingin menggunakan lokasi sekolah default.</p>
                </div>
                
                <button type="submit" name="add_agenda" class="neubrutal-btn bg-pramuka-emerald text-white w-full py-4 text-lg mt-4 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                    <i class="fas fa-paper-plane mr-2"></i> TERBITKAN
                </button>
            </form>
        </div>
    </div>

    <!-- List Side -->
    <div class="lg:col-span-2">
        <div class="neubrutal-card bg-white overflow-hidden">
            <div class="p-6 border-b-4 border-black bg-gray-50 flex items-center justify-between">
                <h3 class="text-xl font-black uppercase italic"><i class="fas fa-list mr-2 text-pramuka-emerald"></i> Agenda Terbit</h3>
                <span class="badge bg-pramuka-emerald text-white border-2 border-black"><?= $agendas->num_rows ?> AGENDA</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full border-none m-0">
                    <thead>
                        <tr class="bg-black text-white">
                            <th class="p-4 text-left border-r-4 border-white/20 text-xs">AGENDA & LOKASI</th>
                            <th class="p-4 text-left border-r-4 border-white/20 text-xs">WAKTU PELAKSANAAN</th>
                            <th class="p-4 text-center border-r-4 border-white/20 text-xs">STATUS</th>
                            <th class="p-4 text-center text-xs">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($agendas && $agendas->num_rows > 0): while($g = $agendas->fetch_assoc()): 
                            $now = date('H:i:s');
                            $tgl_now = date('Y-m-d');
                            $is_today = ($g['tanggal'] == $tgl_now);
                            $is_active = ($is_today && $now >= $g['jam_mulai'] && $now <= $g['jam_selesai']);
                            $is_expired = ($tgl_now > $g['tanggal'] || ($is_today && $now > $g['jam_selesai']));
                        ?>
                        <tr class="hover:bg-pramuka-krem transition-colors border-b-4 border-black">
                            <td class="p-4 border-r-4 border-black">
                                <div class="font-black uppercase text-sm italic"><?= htmlspecialchars($g['judul']) ?></div>
                                <div class="text-[10px] font-bold text-gray-500 uppercase mt-1">
                                    <?php if($g['latitude']): ?>
                                        <i class="fas fa-map-marker-alt mr-1 text-pramuka-red"></i> Kustom (<?= substr($g['latitude'],0,8) ?>, <?= substr($g['longitude'],0,8) ?>)
                                    <?php else: ?>
                                        <i class="fas fa-school mr-1 text-pramuka-brown"></i> Lokasi Sekolah Default
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="p-4 border-r-4 border-black">
                                <div class="text-sm font-black italic flex items-center gap-2">
                                    <i class="far fa-calendar-alt text-pramuka-emerald"></i> <?= date('d M Y', strtotime($g['tanggal'])) ?>
                                </div>
                                <div class="text-xs font-bold text-gray-500 flex items-center gap-2 mt-1 uppercase italic">
                                    <i class="far fa-clock"></i> <?= substr($g['jam_mulai'], 0, 5) ?> - <?= substr($g['jam_selesai'], 0, 5) ?> WIB
                                </div>
                            </td>
                            <td class="p-4 border-r-4 border-black text-center">
                                <?php if($is_active): ?>
                                    <span class="badge bg-green-500 text-white border-2 border-black animate-pulse shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">AKTIF</span>
                                <?php elseif($is_expired): ?>
                                    <span class="badge bg-gray-200 text-gray-500 border-2 border-black uppercase italic">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-blue-500 text-white border-2 border-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] uppercase">Mendatang</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-center">
                                <?php if($g['pembina_id'] == $pembina_id): ?>
                                <a href="?delete=<?= $g['id'] ?>" onclick="return confirm('Hapus agenda ini?')" class="neubrutal-btn-sm bg-pramuka-red text-white hover:scale-110" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <?php else: ?>
                                <div class="text-gray-300" title="Hanya pembuat yang bisa menghapus"><i class="fas fa-lock"></i></div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center gap-4 text-gray-400">
                                    <i class="fas fa-calendar-times text-6xl"></i>
                                    <p class="font-black uppercase tracking-widest italic">Belum ada agenda terbit.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key=<?= GMAPS_API_KEY ?>&callback=initMap" async defer></script>
<script>
    let map, marker, radiusCircle;
    function initMap() {
        const latInput = document.getElementById('lat');
        const lngInput = document.getElementById('lng');
        const radiusVal = <?= (int)($profil['radius_absen'] ?? 100) ?>;
        
        // Lokasi default (sekolah)
        const defaultPos = { 
            lat: <?= (float)($profil['lat_sekolah'] ?? -6.99944) ?>, 
            lng: <?= (float)($profil['lng_sekolah'] ?? 107.56806) ?> 
        };

        map = new google.maps.Map(document.getElementById("map-picker"), {
            zoom: 15,
            center: defaultPos,
            mapTypeId: 'hybrid',
            mapTypeControl: true,
            streetViewControl: false
        });

        marker = new google.maps.Marker({
            map: map,
            draggable: true,
            animation: google.maps.Animation.DROP,
            position: defaultPos, // Set posisi awal
            title: "Tarik pin ke lokasi absen"
        });

        // Visualisasi Radius
        radiusCircle = new google.maps.Circle({
            strokeColor: "#10b981",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: "#10b981",
            fillOpacity: 0.2,
            map: map,
            center: defaultPos,
            radius: radiusVal
        });

        // Fungsi Update Koordinat
        function updateCoords(lat, lng) {
            document.getElementsByName('latitude')[0].value = lat.toFixed(8);
            document.getElementsByName('longitude')[0].value = lng.toFixed(8);
            radiusCircle.setCenter({lat: lat, lng: lng});
        }

        // Klik map untuk set marker
        map.addListener('click', function(e) {
            const pos = e.latLng;
            marker.setPosition(pos);
            updateCoords(pos.lat(), pos.lng());
        });

        // Geser marker
        marker.addListener('dragend', function() {
            const pos = marker.getPosition();
            updateCoords(pos.lat(), pos.lng());
        });
    }
</script>




<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

// Cek sesi siswa
if (!isSiswa()) {
    echo json_encode(['success' => false, 'message' => 'Sesi berakhir, silakan login ulang.']);
    exit();
}

// Ambil input JSON
$input = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$agenda_id = (int)($input['agenda_id'] ?? 0);
$lat_user = filter_var($input['lat'] ?? 0, FILTER_VALIDATE_FLOAT);
$lng_user = filter_var($input['lng'] ?? 0, FILTER_VALIDATE_FLOAT);

if (!$agenda_id || !$lat_user || !$lng_user) {
    echo json_encode(['success' => false, 'message' => 'Data input tidak lengkap atau tidak valid.']);
    exit();
}

// 1. Cek Agenda Aktif
$today = date('Y-m-d');
$now = date('H:i:s');
$agenda = $conn->query("SELECT * FROM agenda_absensi WHERE id = $agenda_id AND tanggal = '$today' AND '$now' BETWEEN jam_mulai AND jam_selesai LIMIT 1")->fetch_assoc();

if (!$agenda) {
    echo json_encode(['success' => false, 'message' => 'Agenda tidak ditemukan atau sudah tidak aktif.']);
    exit();
}

// 2. Cek apakah sudah absen untuk agenda ini
$check = $conn->query("SELECT id FROM absensi WHERE siswa_id = $user_id AND agenda_id = $agenda_id LIMIT 1");
if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Anda sudah melakukan absensi untuk agenda ini.']);
    exit();
}

// 3. Verifikasi Jarak
// Gunakan koordinat agenda jika ada, jika tidak gunakan koordinat sekolah dari profil
$lat_target = (!empty($agenda['latitude'])) ? (float)$agenda['latitude'] : (float)($profil['lat_sekolah'] ?? 0);
$lng_target = (!empty($agenda['longitude'])) ? (float)$agenda['longitude'] : (float)($profil['lng_sekolah'] ?? 0);
$radius_limit = (float)($profil['radius_absen'] ?? 100);

$distance = calculateDistance($lat_user, $lng_user, $lat_target, $lng_target);

if ($distance > $radius_limit) {
    echo json_encode([
        'success' => false, 
        'message' => 'Gagal! Anda berada di luar radius (' . round($distance) . 'm). Maksimum: ' . $radius_limit . 'm.'
    ]);
    exit();
}

// 4. Simpan ke Database
$sql = "INSERT INTO absensi (siswa_id, agenda_id, latitude, longitude, status) VALUES (?, ?, ?, ?, 'hadir')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iidd", $user_id, $agenda_id, $lat_user, $lng_user);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Presensi berhasil dicatat untuk: ' . $agenda['judul']]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data: ' . $conn->error]);
}
?>

<?php
ob_start();
require_once __DIR__ . '/../includes/config.php';
if (!isSiswa()) redirect('../login.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agenda_id'])) {
    $siswa_id = $_SESSION['user_id'];
    $agenda_id = (int)$_POST['agenda_id'];
    $lat = sanitize($conn, $_POST['lat']);
    $lng = sanitize($conn, $_POST['lng']);
    $jam_sekarang = date('H:i:s');
    $tgl_sekarang = date('Y-m-d');

    // Pastikan agenda masih aktif
    $check_agenda = $conn->query("SELECT id FROM agenda_absensi WHERE id=$agenda_id AND tanggal='$tgl_sekarang' AND '$jam_sekarang' BETWEEN jam_mulai AND jam_selesai");
    
    if ($check_agenda->num_rows > 0) {
        // Cek apakah sudah absen
        $check_absent = $conn->query("SELECT id FROM absensi WHERE siswa_id=$siswa_id AND agenda_id=$agenda_id");
        if ($check_absent->num_rows == 0) {
            // Gunakan nama kolom yang benar: status, latitude, longitude
            $sql = "INSERT INTO absensi (siswa_id, agenda_id, latitude, longitude, status) 
                    VALUES ($siswa_id, $agenda_id, '$lat', '$lng', 'hadir')";
            
            if ($conn->query($sql)) {
                header('Location: index.php?success=1');
                exit;
            } else {
                die("Gagal simpan: " . $conn->error);
            }
        }
    }
}

header('Location: index.php');
exit;

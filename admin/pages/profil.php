<?php
$pageTitle = 'Pengaturan Umum & Profil';
require_once '../includes/header.php';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pastikan kolom gmaps_api_key ada
    $check_col = $conn->query("SHOW COLUMNS FROM profil LIKE 'gmaps_api_key'");
    if ($check_col->num_rows == 0) {
        $conn->query("ALTER TABLE profil ADD COLUMN gmaps_api_key VARCHAR(255) NULL AFTER radius_absen");
    }
    
    // Pastikan kolom gmaps_iframe ada
    $check_col2 = $conn->query("SHOW COLUMNS FROM profil LIKE 'gmaps_iframe'");
    if ($check_col2->num_rows == 0) {
        $conn->query("ALTER TABLE profil ADD COLUMN gmaps_iframe TEXT NULL AFTER email");
    }

    $nama_gudep  = sanitize($conn, $_POST['nama_gudep'] ?? '');
    $nomor_gudep = sanitize($conn, $_POST['nomor_gudep'] ?? '');
    $alamat      = sanitize($conn, $_POST['alamat'] ?? '');
    $sejarah     = sanitize($conn, $_POST['sejarah'] ?? '');
    $visi        = sanitize($conn, $_POST['visi'] ?? '');
    $misi        = sanitize($conn, $_POST['misi'] ?? '');
    $telepon     = sanitize($conn, $_POST['telepon'] ?? '');
    $email       = sanitize($conn, $_POST['email'] ?? '');
    
    // Social Media
    $instagram   = sanitize($conn, $_POST['instagram'] ?? '#');
    $facebook    = sanitize($conn, $_POST['facebook'] ?? '#');
    $youtube     = sanitize($conn, $_POST['youtube'] ?? '#');
    $tiktok      = sanitize($conn, $_POST['tiktok'] ?? '#');
    $gmaps_iframe = $_POST['gmaps_iframe'] ?? ''; // Do not fully sanitize HTML iframe tags here, or use htmlspecialchars
    // To be safe with iframes, we will escape single quotes for SQL insertion but keep the HTML structure
    $gmaps_iframe = $conn->real_escape_string($gmaps_iframe);

    // GPS Settings (Removed, moved to absensi.php)
    // $lat_sekolah   = sanitize($conn, $_POST['lat_sekolah'] ?? '0');
    // ...

    $existing = $conn->query("SELECT id FROM profil LIMIT 1")->fetch_assoc();
    if ($existing) {
        $sql = "UPDATE profil SET 
                nama_gudep='$nama_gudep', 
                nomor_gudep='$nomor_gudep', 
                alamat='$alamat', 
                sejarah='$sejarah', 
                visi='$visi', 
                misi='$misi', 
                telepon='$telepon', 
                email='$email',
                instagram='$instagram',
                facebook='$facebook',
                youtube='$youtube',
                tiktok='$tiktok',
                gmaps_iframe='$gmaps_iframe'
                WHERE id={$existing['id']}";
        $conn->query($sql);
    } else {
        $sql = "INSERT INTO profil (nama_gudep, nomor_gudep, alamat, sejarah, visi, misi, telepon, email, instagram, facebook, youtube, tiktok, gmaps_iframe) 
                VALUES ('$nama_gudep', '$nomor_gudep', '$alamat', '$sejarah', '$visi', '$misi', '$telepon', '$email', '$instagram', '$facebook', '$youtube', '$tiktok', '$gmaps_iframe')";
        $conn->query($sql);
    }
    $success = 'Pengaturan berhasil disimpan.';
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
            <i class="fas fa-exclamation-circle text-2xl"></i> <?= $error ?>
        </div>
    <?php endif; ?>
</div>

<form method="POST">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-8">
            <div class="neubrutal-card p-8 bg-white space-y-8">
                <div class="border-b-4 border-black pb-4">
                    <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-id-card mr-3 text-pramuka-brown"></i> Informasi Dasar</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2 space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest">Nama Gugus Depan</label>
                        <input type="text" name="nama_gudep" value="<?= htmlspecialchars($profil['nama_gudep'] ?? '') ?>" class="neubrutal-input" placeholder="Contoh: PRAMUKA SMPN 2 KATAPANG">
                    </div>
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest">Nomor Gudep</label>
                        <input type="text" name="nomor_gudep" value="<?= htmlspecialchars($profil['nomor_gudep'] ?? '') ?>" class="neubrutal-input" placeholder="28.066 - 28.065">
                    </div>
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest">Telepon Pangkalan</label>
                        <input type="text" name="telepon" value="<?= htmlspecialchars($profil['telepon'] ?? '') ?>" class="neubrutal-input" placeholder="083xxxxxxxxx">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" class="neubrutal-input" placeholder="Alamat lengkap pangkalan..."><?= htmlspecialchars($profil['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest text-pramuka-red">Google Maps Embed (Iframe)</label>
                        <textarea name="gmaps_iframe" rows="4" class="neubrutal-input font-mono text-xs bg-gray-50" placeholder="<iframe src='...' ...></iframe>"><?= htmlspecialchars($profil['gmaps_iframe'] ?? '') ?></textarea>
                        <p class="text-[10px] font-bold text-gray-500 uppercase italic mt-1"><i class="fas fa-info-circle"></i> Salin kode 'Sematkan Peta' dari Google Maps</p>
                    </div>
                </div>
            </div>

            <div class="neubrutal-card p-8 bg-white space-y-8">
                <div class="border-b-4 border-black pb-4">
                    <h3 class="text-2xl font-black uppercase italic"><i class="fas fa-history mr-3 text-pramuka-yellow"></i> Visi, Misi & Sejarah</h3>
                </div>
                
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs tracking-widest">Sejarah Singkat</label>
                        <textarea name="sejarah" rows="6" class="neubrutal-input"><?= htmlspecialchars($profil['sejarah'] ?? '') ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block font-black uppercase text-xs tracking-widest">Visi</label>
                            <textarea name="visi" rows="5" class="neubrutal-input"><?= htmlspecialchars($profil['visi'] ?? '') ?></textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="block font-black uppercase text-xs tracking-widest">Misi</label>
                            <textarea name="misi" rows="5" class="neubrutal-input" placeholder="Gunakan baris baru untuk setiap poin..."><?= htmlspecialchars($profil['misi'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-8">
            <div class="neubrutal-card p-8 bg-white space-y-6">
                <div class="border-b-4 border-black pb-4">
                    <h3 class="text-xl font-black uppercase italic"><i class="fas fa-share-alt mr-3 text-blue-500"></i> Media Sosial</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 font-black uppercase text-xs"><i class="fab fa-instagram text-pink-600"></i> Instagram</label>
                        <input type="text" name="instagram" value="<?= htmlspecialchars($profil['instagram'] ?? '#') ?>" class="neubrutal-input">
                    </div>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 font-black uppercase text-xs"><i class="fab fa-facebook text-blue-800"></i> Facebook</label>
                        <input type="text" name="facebook" value="<?= htmlspecialchars($profil['facebook'] ?? '#') ?>" class="neubrutal-input">
                    </div>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 font-black uppercase text-xs"><i class="fab fa-youtube text-red-600"></i> YouTube</label>
                        <input type="text" name="youtube" value="<?= htmlspecialchars($profil['youtube'] ?? '#') ?>" class="neubrutal-input">
                    </div>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 font-black uppercase text-xs"><i class="fab fa-tiktok text-black"></i> TikTok</label>
                        <input type="text" name="tiktok" value="<?= htmlspecialchars($profil['tiktok'] ?? '#') ?>" class="neubrutal-input">
                    </div>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 font-black uppercase text-xs"><i class="fas fa-envelope text-pramuka-brown"></i> Email Resmi</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($profil['email'] ?? '') ?>" class="neubrutal-input">
                    </div>
                </div>
            </div>

            <div class="sticky top-28">
                <button type="submit" class="neubrutal-btn bg-pramuka-yellow w-full py-6 text-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-2 hover:translate-y-2 transition-all">
                    <i class="fas fa-save mr-2"></i> SIMPAN PERUBAHAN
                </button>
                <div class="mt-6 neubrutal-card p-4 bg-pramuka-krem border-dashed text-center">
                    <p class="font-bold text-xs uppercase italic text-gray-600">Pastikan semua data sudah benar sebelum menekan tombol simpan.</p>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>

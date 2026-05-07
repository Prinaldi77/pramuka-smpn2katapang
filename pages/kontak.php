<?php
$pageTitle = 'Aspirasi & Saran';
require_once '../includes/header.php';

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = sanitize($conn, $_POST['nama'] ?? '');
    $email   = sanitize($conn, $_POST['email'] ?? '');
    $subjek  = sanitize($conn, $_POST['subjek'] ?? '');
    $pesan   = sanitize($conn, $_POST['pesan'] ?? '');

    if ($nama && $pesan) {
        $stmt = $conn->prepare("INSERT INTO pesan (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $subjek, $pesan);
        if ($stmt->execute()) $success = 'Terima kasih! Aspirasi Anda telah kami terima untuk kemajuan Pramuka SMPN 2 Katapang.';
        else $error = 'Gagal mengirim aspirasi. Silakan coba lagi.';
    } else {
        $error = 'Nama dan pesan aspirasi tidak boleh kosong.';
    }
}
$profil = $conn->query("SELECT * FROM profil LIMIT 1")->fetch_assoc();
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-yellow border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-6xl md:text-8xl font-black text-black uppercase tracking-tighter italic">Aspirasi <span class="bg-white px-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">& Saran</span></h2>
        <div class="flex items-center justify-center gap-4 mt-8 font-black uppercase text-sm tracking-widest">
            <a href="<?= SITE_URL ?>" class="hover:underline">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="underline decoration-4 underline-offset-8">Kotak Saran</span>
        </div>
    </div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        
        <?php if ($success): ?>
            <div class="neubrutal-card bg-green-400 p-6 mb-12 flex items-center gap-4 font-black uppercase italic">
                <i class="fas fa-check-circle text-2xl"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="neubrutal-card bg-pramuka-red text-white p-6 mb-12 flex items-center gap-4 font-black uppercase italic">
                <i class="fas fa-exclamation-triangle text-2xl"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <!-- Form Section -->
            <div class="neubrutal-card bg-white p-10 space-y-8">
                <div class="space-y-2">
                    <h3 class="text-4xl font-black uppercase italic tracking-tight">Suara Anda</h3>
                    <p class="font-bold text-gray-500 italic">Sampaikan saran, kritik, atau aspirasi Anda untuk kemajuan Gugus Depan kami.</p>
                </div>

                <form method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs">Nama Lengkap *</label>
                        <input type="text" name="nama" required class="neubrutal-input w-full" placeholder="Siapa nama Anda?">
                    </div>
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs">Alamat Email</label>
                        <input type="email" name="email" class="neubrutal-input w-full" placeholder="email@contoh.com">
                    </div>
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs">Subjek Pesan</label>
                        <input type="text" name="subjek" class="neubrutal-input w-full" placeholder="Perihal apa ini?">
                    </div>
                    <div class="space-y-2">
                        <label class="block font-black uppercase text-xs">Isi Pesan *</label>
                        <textarea name="pesan" required class="neubrutal-input w-full min-h-[150px]" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>
                    <button type="submit" class="neubrutal-btn bg-pramuka-yellow w-full uppercase">
                        Kirim Sekarang <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>

            <!-- Info Section -->
            <div class="space-y-10">
                <div class="neubrutal-card bg-pramuka-brown text-white p-10 space-y-10 rotate-[2deg]">
                    <h3 class="text-3xl font-black uppercase italic border-b-4 border-white pb-4 inline-block">Informasi Kontak</h3>
                    
                    <div class="space-y-8">
                        <div class="flex items-start gap-6 group">
                            <div class="w-16 h-16 bg-white text-black border-4 border-black flex items-center justify-center text-3xl shadow-[6px_6px_0px_0px_rgba(255,215,0,1)] flex-shrink-0">
                                <i class="fas fa-phone-volume"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-black uppercase italic">Hubungi Kami</h4>
                                <p class="font-bold text-gray-300 italic"><?= htmlspecialchars($profil['telepon'] ?? '-') ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="neubrutal-card bg-white p-10 rotate-[-1deg] space-y-6 text-center">
                    <h4 class="text-xl font-black uppercase italic">Waktu Operasional</h4>
                    <p class="font-black text-4xl italic text-pramuka-brown leading-none tracking-tighter">07:00 - 15:00 <span class="text-sm">WIB</span></p>
                    <p class="font-bold text-gray-500 uppercase tracking-widest text-xs border-t-2 border-black pt-4">Senin Sampai Sabtu</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

<?php
$pageTitle = 'Penghargaan & Prestasi';
require_once '../includes/header.php';
$tingkat = sanitize($conn, $_GET['tingkat'] ?? '');
$where = $tingkat ? "WHERE tingkat='$tingkat'" : '';
$prestasi = $conn->query("SELECT * FROM prestasi $where ORDER BY tahun DESC, id DESC");
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-red border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-6xl md:text-8xl font-black text-white uppercase tracking-tighter italic">Galeri <span class="bg-pramuka-yellow text-black px-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">Prestasi</span></h2>
        <div class="flex items-center justify-center gap-4 mt-8 font-black uppercase text-sm tracking-widest text-white">
            <a href="<?= SITE_URL ?>" class="hover:underline">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="underline decoration-4 underline-offset-8">Prestasi</span>
        </div>
    </div>
    <!-- Decorative -->
    <div class="absolute top-10 right-10 w-24 h-24 bg-white border-4 border-black -rotate-12 opacity-30"></div>
    <div class="absolute bottom-5 left-10 w-40 h-12 bg-pramuka-yellow border-4 border-black rotate-6 opacity-30"></div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        <!-- Neubrutal Filter -->
        <div class="flex flex-wrap gap-4 mb-16 justify-center">
            <?php
            $tk = [''=>'Semua Tingkat','nasional'=>'Nasional','provinsi'=>'Provinsi','kabupaten'=>'Kabupaten','kecamatan'=>'Kecamatan','sekolah'=>'Sekolah'];
            foreach($tk as $v => $l): 
                $isActive = $tingkat === $v;
            ?>
            <a href="?tingkat=<?= $v ?>" class="neubrutal-btn-sm <?= $isActive ? 'bg-black text-white' : 'bg-white text-black hover:bg-pramuka-yellow' ?>">
                <?= $l ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if ($prestasi->num_rows > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <?php while ($p = $prestasi->fetch_assoc()): ?>
            <div class="neubrutal-card bg-white p-8 md:p-10 flex flex-col md:flex-row gap-10 items-start group hover:-translate-y-2">
                <!-- Trophy Icon Container -->
                <div class="w-24 h-24 bg-pramuka-yellow border-4 border-black flex items-center justify-center text-4xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] group-hover:rotate-12 transition-transform flex-shrink-0">
                    <i class="fas fa-trophy text-black"></i>
                </div>
                
                <div class="flex-1 space-y-6">
                    <div class="space-y-3">
                        <span class="bg-black text-white px-3 py-1 font-black text-[10px] uppercase tracking-widest italic border border-black shadow-[2px_2px_0px_0px_rgba(255,215,0,1)]">
                            Tingkat <?= ucfirst($p['tingkat']) ?>
                        </span>
                        <h3 class="text-3xl font-black uppercase italic tracking-tight leading-none"><?= htmlspecialchars($p['nama_prestasi']) ?></h3>
                        <p class="font-bold text-gray-500 italic flex items-center gap-2">
                            <i class="fas fa-building text-pramuka-brown"></i> <?= htmlspecialchars($p['penyelenggara'] ?? '-') ?>
                        </p>
                    </div>

                    <div class="pt-6 border-t-4 border-black flex justify-between items-center">
                        <div class="flex items-center gap-2 font-black text-sm uppercase italic">
                            <i class="fas fa-calendar-star text-pramuka-red"></i> TAHUN <?= $p['tahun'] ?>
                        </div>
                        <?php if ($p['kategori']): ?>
                            <span class="bg-pramuka-krem border-2 border-black px-3 py-1 font-black text-[10px] uppercase italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                <?= htmlspecialchars($p['kategori']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="neubrutal-card bg-white p-20 text-center space-y-6">
            <i class="fas fa-medal text-8xl text-pramuka-yellow opacity-10"></i>
            <h3 class="text-3xl font-black uppercase italic">Belum Ada Catatan Prestasi</h3>
            <p class="font-bold text-gray-500 italic max-w-md mx-auto">Kami sedang mendokumentasikan pencapaian luar biasa anggota Gugus Depan pangkalan SMPN 2 Katapang.</p>
            <a href="prestasi.php" class="neubrutal-btn bg-pramuka-red text-white inline-flex">Tampilkan Semua</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

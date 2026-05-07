<?php
$pageTitle = 'Kepengurusan Gudep';
require_once '../includes/header.php';

// Fetch active board members
$pengurus = $conn->query("SELECT * FROM pengurus WHERE aktif = 1 ORDER BY urutan ASC");
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-brown border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-6xl md:text-8xl font-black text-white uppercase tracking-tighter italic">Dewan <span class="bg-pramuka-yellow text-black px-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">Ambalan</span></h2>
        <div class="flex items-center justify-center gap-4 mt-8 font-black uppercase text-sm tracking-widest text-white/80">
            <a href="<?= SITE_URL ?>" class="hover:text-pramuka-yellow">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-pramuka-yellow underline decoration-4 underline-offset-8">Kepengurusan</span>
        </div>
    </div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        <div class="text-center mb-20 space-y-4">
            <span class="bg-pramuka-red text-white px-4 py-1 font-black uppercase text-xs tracking-widest italic border-2 border-black">Struktur Organisasi</span>
            <h3 class="text-4xl font-black uppercase italic tracking-tight">Para Pemimpin Muda <span class="underline decoration-pramuka-yellow decoration-8">Satria Batara</span></h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
            <?php if ($pengurus && $pengurus->num_rows > 0): while($p = $pengurus->fetch_assoc()): ?>
                <div class="neubrutal-card bg-white p-8 text-center group hover:-translate-y-2">
                    <div class="w-40 h-40 border-4 border-black overflow-hidden mx-auto mb-8 rotate-[-2deg] group-hover:rotate-0 transition-transform bg-pramuka-krem shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
                        <?php if($p['foto']): ?>
                            <img src="<?= SITE_URL ?>/assets/images/pengurus/<?= $p['foto'] ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-5xl text-black/10">
                                <i class="fas fa-user-ninja"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="space-y-1">
                            <h4 class="text-xl font-black uppercase italic tracking-tight"><?= htmlspecialchars($p['nama']) ?></h4>
                            <p class="font-black text-xs uppercase tracking-widest text-pramuka-brown bg-pramuka-yellow inline-block px-3 py-1 border border-black italic shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                <?= htmlspecialchars($p['jabatan']) ?>
                            </p>
                        </div>
                        <div class="font-black text-sm uppercase italic text-gray-500 border-t-2 border-black pt-4">
                            KLS <?= htmlspecialchars($p['kelas']) ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <div class="col-span-full neubrutal-card p-20 text-center bg-gray-50">
                    <i class="fas fa-users-slash text-7xl text-pramuka-red opacity-10 mb-6"></i>
                    <p class="font-black uppercase italic tracking-widest text-gray-400">Data kepengurusan sedang dalam proses pembaruan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/header.php'; ?>

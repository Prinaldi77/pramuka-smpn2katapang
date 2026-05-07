<?php
$pageTitle = 'Profil Gugus Depan';
require_once '../includes/header.php';
$profil = $conn->query("SELECT * FROM profil LIMIT 1")->fetch_assoc();
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-brown border-b-8 border-black py-24 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        <h2 class="text-6xl md:text-8xl font-black text-white uppercase tracking-tighter italic">Profil <span class="bg-pramuka-yellow text-black border-4 border-black px-4 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">Gudep</span></h2>
        <div class="flex items-center gap-4 mt-8 font-black uppercase text-sm tracking-widest text-white/80">
            <a href="<?= SITE_URL ?>" class="hover:text-pramuka-yellow">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-pramuka-yellow underline decoration-4 underline-offset-8">Profil</span>
        </div>
    </div>
    <!-- Decorative Boxes -->
    <div class="absolute top-10 right-10 w-32 h-32 bg-pramuka-yellow border-8 border-black -rotate-12 opacity-50"></div>
    <div class="absolute -bottom-10 -left-10 w-64 h-20 bg-pramuka-red border-8 border-black rotate-6 opacity-30"></div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        <!-- Main Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16 items-start">
            
            <!-- Sidebar: Identity Card -->
            <aside class="lg:sticky lg:top-32">
                <div class="neubrutal-card p-10 bg-white space-y-8">
                    <div class="text-center space-y-6">
                        <div class="inline-block neubrutal-card p-4 bg-pramuka-krem rotate-[-3deg]">
                            <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg?v=2" alt="Logo" class="h-40 w-40 object-contain mx-auto">
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-2xl font-black uppercase tracking-tight italic"><?= htmlspecialchars($profil['nama_gudep'] ?? 'PRAMUKA SMPN 2 KATAPANG') ?></h3>
                            <p class="font-black text-pramuka-brown uppercase tracking-[0.2em] bg-pramuka-yellow px-2 inline-block shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] border border-black italic">GUDEP <?= htmlspecialchars($profil['nomor_gudep'] ?? '-') ?></p>
                        </div>
                    </div>

                    <div class="space-y-6 pt-6 border-t-4 border-black">
                        <div class="flex items-start gap-4 font-bold text-sm">
                            <i class="fas fa-map-marker-alt text-pramuka-red mt-1"></i>
                            <span class="leading-relaxed"><?= htmlspecialchars($profil['alamat'] ?? '-') ?></span>
                        </div>
                        <div class="flex items-center gap-4 font-bold text-sm">
                            <i class="fas fa-phone text-pramuka-brown"></i>
                            <span><?= htmlspecialchars($profil['telepon'] ?? '-') ?></span>
                        </div>
                        <div class="flex items-center gap-4 font-bold text-sm">
                            <i class="fas fa-envelope text-blue-600"></i>
                            <span class="truncate"><?= htmlspecialchars($profil['email'] ?? '-') ?></span>
                        </div>
                    </div>

                    <div class="bg-black text-white p-6 neubrutal-card rotate-[2deg] text-center">
                        <p class="font-black italic text-xs leading-loose tracking-widest uppercase">"Satyaku Kudarmakan,<br>Darmaku Kubaktikan"</p>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <article class="lg:col-span-2 space-y-16">
                
                <!-- Sejarah -->
                <div class="space-y-10">
                    <div class="space-y-4">
                        <span class="bg-pramuka-red text-white px-4 py-1 font-black uppercase text-xs tracking-widest italic border-2 border-black">Sejarah Kita</span>
                        <h2 class="text-5xl font-black uppercase tracking-tighter">Jejak Langkah <span class="bg-pramuka-yellow px-2 border-4 border-black italic underline">Perjuangan</span></h2>
                    </div>
                    <div class="text-xl font-bold text-gray-700 leading-relaxed italic border-l-8 border-pramuka-brown pl-8 py-4 space-y-6">
                        <?= nl2br(htmlspecialchars($profil['sejarah'] ?? 'Informasi sejarah belum tersedia.')) ?>
                    </div>
                </div>

                <!-- Vision & Mission -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pt-16 border-t-8 border-black">
                    <!-- Vision -->
                    <div class="neubrutal-card bg-pramuka-yellow p-10 space-y-6 relative overflow-hidden">
                        <i class="fas fa-quote-right absolute top-[-20px] right-[-20px] text-9xl text-black/5"></i>
                        <span class="bg-black text-white px-4 py-1 font-black uppercase text-xs tracking-widest italic">Visi Kita</span>
                        <h4 class="text-3xl font-black uppercase leading-tight italic">Mewujudkan Generasi Unggul</h4>
                        <p class="font-black italic text-lg leading-relaxed border-l-4 border-black pl-4">
                            "<?= htmlspecialchars($profil['visi'] ?? '-') ?>"
                        </p>
                    </div>

                    <!-- Mission -->
                    <div class="neubrutal-card bg-white p-10 space-y-8">
                        <h4 class="text-3xl font-black uppercase italic border-b-4 border-black pb-4 inline-block">Misi Perjuangan</h4>
                        <ul class="space-y-6 font-bold text-lg italic">
                            <?php 
                            $misi = explode("\n", $profil['misi'] ?? '');
                            foreach($misi as $m): 
                                if(trim($m)):
                            ?>
                                <li class="flex items-start gap-4">
                                    <div class="w-8 h-8 bg-pramuka-brown text-white border-2 border-black flex items-center justify-center flex-shrink-0 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span><?= htmlspecialchars(trim($m)) ?></span>
                                </li>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </ul>
                    </div>
                </div>

            </article>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

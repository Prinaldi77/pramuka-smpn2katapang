<?php
$pageTitle = 'Beranda';
require_once 'includes/header.php';

// Fetch Dynamic Data
$kegiatan = $conn->query("SELECT * FROM kegiatan ORDER BY tanggal DESC LIMIT 4");
$berita = $conn->query("SELECT * FROM berita WHERE published=1 ORDER BY created_at DESC LIMIT 3");

// Stats Calculation
$jml_kegiatan = $conn->query("SELECT COUNT(*) as total FROM kegiatan")->fetch_assoc()['total'] ?? 0;
$jml_prestasi = $conn->query("SELECT COUNT(*) as total FROM prestasi")->fetch_assoc()['total'] ?? 0;
$jml_anggota = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE status='aktif'")->fetch_assoc()['total'] ?? 0;

// Fetch Top Pengurus
$top_pengurus = $conn->query("SELECT * FROM pengurus WHERE aktif=1 ORDER BY urutan ASC LIMIT 4");
?>

<!-- Hero Section -->
<section class="relative min-h-[80vh] flex items-center overflow-hidden border-b-8 border-black bg-pramuka-brown py-12 md:py-20">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-10">
        <div class="space-y-6 md:space-y-8 animate-fade-up">
            <span class="inline-block bg-white border-2 md:border-4 border-black px-4 md:px-6 py-2 font-black uppercase tracking-widest text-[10px] md:text-sm shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rotate-[-2deg]">
                Sistem Informasi Pramuka SMPN 2 Katapang
            </span>
            <h2 class="text-5xl md:text-8xl font-black text-white leading-none uppercase tracking-tighter">
                Membangun <br> <span class="bg-pramuka-yellow text-black border-4 md:border-8 border-black px-4 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] md:shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] italic">Karakter</span>
            </h2>
            <p class="text-lg md:text-xl font-bold text-white/90 max-w-lg leading-relaxed italic underline decoration-white decoration-2 md:decoration-4 underline-offset-4 md:underline-offset-8">
                Wadah pembentukan pemimpin masa depan yang tangguh, mandiri, dan berjiwa sosial tinggi.
            </p>
            <div class="flex flex-wrap gap-4 md:gap-6 pt-4">
                <a href="pages/profil.php" class="neubrutal-btn bg-pramuka-yellow text-xs md:text-base">Jelajahi Profil <i class="fas fa-compass"></i></a>
                <a href="pages/kegiatan.php" class="neubrutal-btn bg-white text-xs md:text-base">Agenda Kegiatan <i class="fas fa-calendar"></i></a>
            </div>
        </div>
        
        <div class="relative mt-8 lg:mt-0 animate-fade-up delay-200">
            <div class="neubrutal-card bg-white p-2 md:p-4 rotate-[2deg] md:rotate-[3deg] relative z-20">
                <img src="<?= SITE_URL ?>/assets/images/GTP.jpg" alt="Hero" class="border-4 border-black w-full h-[300px] md:h-[500px] object-cover filter contrast-[1.05] brightness-[1.02] saturate-[1.1]">
            </div>
            <!-- Decorative Box -->
            <div class="absolute -top-4 md:-top-10 -right-4 md:-right-10 w-24 h-24 md:w-40 md:h-40 bg-pramuka-yellow border-4 md:border-8 border-black -z-10 animate-pulse"></div>
            <div class="absolute -bottom-4 md:-bottom-10 -left-4 md:-left-10 w-40 md:w-64 h-16 md:h-24 bg-pramuka-red border-4 md:border-8 border-black -z-10 rotate-[-5deg]"></div>
        </div>
    </div>
</section>

<!-- Stats Grid -->
<section class="container mx-auto px-6 -mt-8 md:-mt-16 relative z-30">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        <div class="neubrutal-card p-6 md:p-10 bg-white text-center hover:-translate-y-2">
            <div class="text-5xl md:text-7xl font-black mb-2 md:mb-4 tracking-tighter text-pramuka-brown italic underline decoration-pramuka-yellow decoration-4 md:decoration-8"><?= $jml_anggota ?>+</div>
            <p class="font-black uppercase tracking-widest text-[10px] md:text-sm italic">Anggota Aktif</p>
        </div>
        <div class="neubrutal-card p-6 md:p-10 bg-pramuka-yellow text-center hover:-translate-y-2">
            <div class="text-5xl md:text-7xl font-black mb-2 md:mb-4 tracking-tighter italic underline decoration-black decoration-4 md:decoration-8"><?= $jml_kegiatan ?></div>
            <p class="font-black uppercase tracking-widest text-[10px] md:text-sm italic">Kegiatan Sukses</p>
        </div>
        <div class="neubrutal-card p-6 md:p-10 bg-white text-center hover:-translate-y-2">
            <div class="text-5xl md:text-7xl font-black mb-2 md:mb-4 tracking-tighter text-pramuka-red italic underline decoration-pramuka-yellow decoration-4 md:decoration-8"><?= $jml_prestasi ?></div>
            <p class="font-black uppercase tracking-widest text-[10px] md:text-sm italic">Prestasi</p>
        </div>
    </div>
</section>

<!-- Open Recruitment Spotlight -->
<section class="py-24 bg-pramuka-krem relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="neubrutal-card bg-white p-8 md:p-16 flex flex-col lg:flex-row gap-16 items-center relative z-10">
            <!-- Poster Image -->
            <div class="lg:w-1/2 relative group">
                <div class="neubrutal-card bg-black p-2 rotate-[-2deg] group-hover:rotate-0 transition-transform duration-500">
                    <img src="<?= SITE_URL ?>/assets/images/poster-recruitment.jpg" alt="Open Recruitment" class="border-4 border-black w-full shadow-[8px_8px_0px_0px_rgba(255,215,0,1)] filter contrast-[1.05] saturate-[1.1]">
                </div>
                <!-- Decorative Elements -->
                <div class="absolute -top-6 -left-6 w-20 h-20 bg-pramuka-red border-4 border-black -z-10 rotate-12"></div>
            </div>

            <!-- Content -->
            <div class="lg:w-1/2 space-y-10">
                <div class="space-y-4">
                    <span class="bg-pramuka-yellow text-black px-4 py-1 font-black uppercase text-xs tracking-[0.3em] border-2 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        Bergabunglah Sekarang
                    </span>
                    <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter italic leading-none">
                        Jadilah Bagian <br> Dari <span class="underline decoration-pramuka-brown decoration-8">Satria Batara</span>
                    </h2>
                </div>
                
                <p class="text-xl font-bold text-gray-700 italic leading-relaxed border-l-8 border-black pl-6">
                    Penerimaan anggota baru Pramuka SMPN 2 Katapang Gugus Depan 28.065 - 28.066 telah dibuka! Tempa karaktermu, asah keterampilanmu, dan buatlah kenangan tak terlupakan.
                </p>

                <div class="flex flex-col sm:flex-row gap-6">
                    <a href="https://wa.me/6289520116268" target="_blank" class="neubrutal-btn bg-emerald-500 text-white text-lg hover:bg-emerald-600 transition-colors">
                        Daftar via WhatsApp <i class="fab fa-whatsapp ml-2"></i>
                    </a>
                    <a href="pages/profil.php" class="neubrutal-btn bg-white text-lg">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="pt-8 border-t-4 border-black flex gap-8">
                    <div class="text-center">
                        <p class="font-black text-2xl tracking-tighter">28.065</p>
                        <p class="text-[10px] font-black uppercase text-gray-400">Putra</p>
                    </div>
                    <div class="w-px h-10 bg-black"></div>
                    <div class="text-center">
                        <p class="font-black text-2xl tracking-tighter">28.066</p>
                        <p class="text-[10px] font-black uppercase text-gray-400">Putri</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Background Decoration -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-pramuka-yellow/20 -skew-x-12 transform translate-x-20"></div>
</section>

<!-- Dewan Ambalan Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-20 space-y-4">
            <span class="inline-block bg-pramuka-yellow border-4 border-black px-6 py-2 font-black uppercase text-xs tracking-[0.3em] shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rotate-[-1deg]">Struktur Organisasi</span>
            <h2 class="text-6xl md:text-8xl font-black uppercase tracking-tighter italic leading-none">Dewan <br> <span class="bg-black text-white px-4 border-4 border-black italic">Ambalan</span></h2>
            <p class="font-bold text-gray-500 italic max-w-2xl mx-auto text-lg mt-6">Mengenal jajaran pemimpin muda Barisan Satria Batara yang berdedikasi tinggi dalam mengemban amanah.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <?php if($top_pengurus && $top_pengurus->num_rows > 0): while($p = $top_pengurus->fetch_assoc()): ?>
            <div class="neubrutal-card group hover:-translate-y-4 hover:shadow-[12px_12px_0px_0px_rgba(255,215,0,1)] transition-all duration-300 overflow-hidden bg-white">
                <div class="h-[400px] overflow-hidden border-b-4 border-black bg-gray-100 relative">
                    <?php if($p['foto']): ?>
                        <img src="<?= SITE_URL ?>/assets/images/pengurus/<?= $p['foto'] ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gray-200">
                            <i class="fas fa-user-tie text-7xl text-gray-400"></i>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <p class="text-white font-black uppercase italic text-xs tracking-widest">Barisan Satria Batara</p>
                    </div>
                </div>
                <div class="p-8 text-center bg-white relative">
                    <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-pramuka-yellow border-2 border-black px-4 py-1 font-black text-[10px] uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <?= htmlspecialchars($p['jabatan']) ?>
                    </div>
                    <h4 class="font-black uppercase text-xl leading-tight mb-2 pt-2 tracking-tighter italic"><?= htmlspecialchars($p['nama']) ?></h4>
                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Masa Bakti <?= htmlspecialchars($p['periode']) ?></div>
                </div>
            </div>
            <?php endwhile; else: ?>
                <div class="col-span-4 text-center py-20 opacity-30">
                    <i class="fas fa-users-slash text-8xl mb-6"></i>
                    <p class="font-black uppercase tracking-[0.5em] italic">Data belum dimuat.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="mt-20 text-center">
            <a href="pages/pengurus.php" class="neubrutal-btn bg-black text-white text-lg px-12 py-5 shadow-[8px_8px_0px_0px_rgba(255,215,0,1)]">
                Lihat Seluruh Pasukan <i class="fas fa-users ml-3"></i>
            </a>
        </div>
    </div>
    <!-- Decorative Background -->
    <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-pramuka-krem rounded-full -z-10 border-4 border-black opacity-50"></div>
</section>

<!-- Latest News -->
<section class="py-24 bg-pramuka-krem border-t-8 border-black">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8">
            <div class="space-y-4">
                <span class="bg-black text-white px-6 py-2 font-black uppercase text-xs tracking-[0.3em] italic border-2 border-black shadow-[4px_4px_0px_0px_rgba(255,215,0,1)]">Kabar Gudep</span>
                <h2 class="text-6xl md:text-8xl font-black uppercase tracking-tighter italic leading-none">Berita <br> <span class="bg-pramuka-yellow px-4 border-4 border-black italic">Terbaru</span></h2>
            </div>
            <a href="pages/berita.php" class="neubrutal-btn bg-white px-8 py-4">Semua Berita <i class="fas fa-arrow-right ml-3 text-pramuka-brown"></i></a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <?php if($berita && $berita->num_rows > 0): while($b = $berita->fetch_assoc()): ?>
            <div class="neubrutal-card bg-white group hover:-translate-y-2 hover:shadow-[12px_12px_0px_0px_rgba(139,69,19,1)] transition-all">
                <div class="h-72 overflow-hidden border-b-4 border-black relative bg-gray-100">
                    <?php if(!empty($b['foto'])): ?>
                        <img src="assets/images/berita/<?= $b['foto'] ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <?php endif; ?>
                    <div class="absolute top-6 left-6 bg-pramuka-yellow border-2 border-black px-4 py-2 font-black text-xs uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <?= date('d M', strtotime($b['created_at'])) ?>
                    </div>
                </div>
                <div class="p-10 space-y-6">
                    <h4 class="text-3xl font-black uppercase leading-none tracking-tighter line-clamp-2 hover:text-pramuka-brown transition-colors italic">
                        <?= htmlspecialchars($b['judul']) ?>
                    </h4>
                    <p class="font-bold text-gray-600 line-clamp-3 italic text-sm leading-relaxed border-l-4 border-black/10 pl-4">
                        <?= substr(strip_tags($b['konten']), 0, 120) ?>...
                    </p>
                    <a href="pages/berita-detail.php?id=<?= $b['id'] ?>" class="inline-flex items-center gap-3 font-black uppercase text-xs tracking-widest border-b-4 border-pramuka-yellow hover:border-black transition-all pb-2 group">
                        Selengkapnya <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </a>
                </div>
            </div>
            <?php endwhile; else: ?>
                <div class="col-span-3 neubrutal-card p-20 text-center bg-white/50 border-dashed">
                    <i class="far fa-newspaper text-6xl text-gray-300 mb-4"></i>
                    <p class="font-black uppercase tracking-widest text-gray-400">Belum ada berita yang diterbitkan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Agenda & Vision Section -->
<section class="py-32 bg-white border-y-8 border-black relative overflow-hidden">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-24 lg:gap-40 items-center relative z-10">
        <!-- Agenda List -->
        <div class="space-y-16">
            <div class="space-y-4">
                <span class="bg-pramuka-yellow text-black px-4 py-1 font-black uppercase text-[10px] tracking-widest border-2 border-black">Coming Soon</span>
                <h3 class="text-5xl font-black uppercase italic tracking-tighter leading-none">Agenda <br> <span class="underline decoration-pramuka-brown decoration-[12px] underline-offset-8">Mendatang</span></h3>
            </div>
            
            <div class="space-y-8">
                <?php if($kegiatan && $kegiatan->num_rows > 0): while($k = $kegiatan->fetch_assoc()): ?>
                <div class="neubrutal-card p-6 flex gap-10 items-center bg-white hover:bg-pramuka-krem transition-all hover:scale-[1.02] cursor-default group">
                    <div class="bg-black text-white p-6 border-4 border-black text-center min-w-[100px] shadow-[6px_6px_0px_0px_rgba(255,215,0,1)] group-hover:rotate-6 transition-transform">
                        <span class="block text-4xl font-black leading-none italic"><?= date('d', strtotime($k['tanggal'])) ?></span>
                        <span class="block text-xs font-black uppercase tracking-widest mt-1"><?= date('M', strtotime($k['tanggal'])) ?></span>
                    </div>
                    <div class="space-y-2">
                        <h4 class="text-2xl font-black uppercase tracking-tighter italic leading-tight group-hover:text-pramuka-brown transition-colors"><?= htmlspecialchars($k['judul']) ?></h4>
                        <div class="flex items-center gap-4 text-[10px] font-black uppercase text-gray-400 italic">
                            <span><i class="fas fa-map-marker-alt mr-2 text-pramuka-red"></i> Pangkalan Utama</span>
                            <span><i class="fas fa-clock mr-2 text-pramuka-yellow"></i> 08:00 WIB</span>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                    <div class="p-12 neubrutal-card bg-gray-50 border-dashed text-center">
                        <p class="font-black uppercase italic tracking-[0.3em] text-gray-300 text-sm">Kalender Kosong</p>
                    </div>
                <?php endif; ?>
            </div>
            <a href="pages/kegiatan.php" class="neubrutal-btn bg-black text-white w-full py-5 text-lg shadow-[8px_8px_0px_0px_rgba(255,215,0,1)]">
                Buka Kalender Kegiatan <i class="fas fa-calendar-alt ml-3"></i>
            </a>
        </div>

        <!-- Vision/Philosophy -->
        <div class="space-y-12">
            <div class="space-y-8">
                <div class="w-24 h-24 bg-pramuka-yellow border-4 border-black flex items-center justify-center rotate-6 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
                    <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg" class="w-16 h-16 object-contain">
                </div>
                <h2 class="text-6xl md:text-8xl font-black uppercase leading-[0.8] tracking-tighter italic">Dwija <br> Katapang, <br> <span class="text-pramuka-brown underline decoration-black decoration-[12px]">Raksa</span></h2>
            </div>
            <div class="relative">
                <i class="fas fa-quote-left absolute -top-8 -left-8 text-6xl text-pramuka-yellow/40 -z-10"></i>
                <p class="text-2xl font-black text-gray-800 italic leading-snug tracking-tight border-l-8 border-pramuka-brown pl-8">
                    "<?= htmlspecialchars($profil['visi'] ?? 'Pramuka SMPN 2 Katapang adalah tempat di mana karakter ditempa, kemandirian diasah, dan persaudaraan dijunjung tinggi demi pengabdian pada bangsa.') ?>"
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                <div class="neubrutal-card p-6 bg-pramuka-krem border-dashed">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-10 h-10 bg-black text-white flex items-center justify-center border-2 border-black rotate-[-6deg]"><i class="fas fa-shield-alt"></i></div>
                        <span class="font-black uppercase text-xs tracking-widest italic">Character Building</span>
                    </div>
                    <p class="text-[10px] font-bold text-gray-600 leading-relaxed italic uppercase tracking-tighter">Membentuk pribadi yang jujur, disiplin, dan bertanggung jawab.</p>
                </div>
                <div class="neubrutal-card p-6 bg-pramuka-krem border-dashed">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-10 h-10 bg-pramuka-red text-white flex items-center justify-center border-2 border-black rotate-[6deg]"><i class="fas fa-mountain"></i></div>
                        <span class="font-black uppercase text-xs tracking-widest italic">Survival Skills</span>
                    </div>
                    <p class="text-[10px] font-bold text-gray-600 leading-relaxed italic uppercase tracking-tighter">Kesiapan mental dan fisik menghadapi tantangan alam.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery & Location Section -->
<section class="py-32 bg-pramuka-krem">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-start">
            <!-- Left: Location -->
            <div class="space-y-10 order-2 lg:order-1">
                <div class="space-y-4">
                    <span class="bg-black text-white px-4 py-1 font-black uppercase text-xs tracking-widest italic">Kunjungi Kami</span>
                    <h3 class="text-5xl font-black uppercase italic tracking-tighter leading-none"><i class="fas fa-map-marked-alt mr-4 text-pramuka-red"></i> Lokasi <br> <span class="bg-pramuka-yellow px-4 border-4 border-black">Pangkalan</span></h3>
                </div>
                
                <div class="neubrutal-card bg-white p-4 h-[500px] rotate-[-1deg] hover:rotate-0 transition-transform duration-500 overflow-hidden relative">
                    <div class="w-full h-full border-4 border-black overflow-hidden [&>iframe]:w-full [&>iframe]:h-full grayscale hover:grayscale-0 transition-all">
                        <?php if (!empty($profil['gmaps_iframe'])): ?>
                            <?= $profil['gmaps_iframe'] ?>
                        <?php else: ?>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.30799738084!2d107.5463692!3d-6.9743456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e89f8983995f%3A0x6b1cced442c54d4a!2sSMPN+2+Katapang!5e0!3m2!1sid!2sid!4v1714496843472!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="flex items-start gap-6 p-6 neubrutal-card bg-white">
                    <div class="w-16 h-16 bg-pramuka-yellow border-4 border-black flex items-center justify-center text-2xl shrink-0"><i class="fas fa-school"></i></div>
                    <div>
                        <h5 class="font-black uppercase tracking-tight text-xl italic mb-1">SMPN 2 Katapang</h5>
                        <p class="text-sm font-bold text-gray-500 italic leading-relaxed">Jl. Terusan Katapang Kulon No.22, Katapang, Kec. Katapang, Kabupaten Bandung, Jawa Barat 40971</p>
                    </div>
                </div>
            </div>

            <!-- Right: Gallery Peek -->
            <div class="space-y-10 order-1 lg:order-2">
                <div class="space-y-4">
                    <span class="bg-black text-white px-4 py-1 font-black uppercase text-xs tracking-widest italic">Momen Gudep</span>
                    <h3 class="text-5xl font-black uppercase italic tracking-tighter leading-none"><i class="fas fa-camera-retro mr-4 text-pramuka-brown"></i> Galeri <br> <span class="bg-white px-4 border-4 border-black italic shadow-[8px_8px_0px_0px_rgba(255,215,0,1)]">Kegiatan</span></h3>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="neubrutal-card h-64 rotate-3 hover:rotate-0 transition-transform overflow-hidden">
                        <img src="<?= SITE_URL ?>/assets/images/GTP.jpg" class="w-full h-full object-cover">
                    </div>
                    <div class="neubrutal-card h-64 -rotate-2 hover:rotate-0 transition-transform overflow-hidden">
                        <img src="<?= SITE_URL ?>/assets/images/poster-recruitment.jpg" class="w-full h-full object-cover">
                    </div>
                    <div class="neubrutal-card h-64 -rotate-6 hover:rotate-0 transition-transform overflow-hidden">
                        <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg" class="w-full h-full object-cover bg-white">
                    </div>
                    <div class="neubrutal-card h-64 rotate-2 hover:rotate-0 transition-transform overflow-hidden flex flex-col items-center justify-center bg-pramuka-yellow group cursor-pointer p-8">
                        <i class="fas fa-images text-5xl mb-4 group-hover:scale-110 transition-transform"></i>
                        <p class="font-black uppercase text-xs tracking-widest text-center">Lihat Seluruh Momen <br> Barisan Satria Batara</p>
                    </div>
                </div>
                
                <div class="p-10 neubrutal-card bg-white relative overflow-hidden group">
                    <div class="relative z-10 space-y-4">
                        <h4 class="text-3xl font-black uppercase italic tracking-tighter">Punya Kenangan Bersama Kami?</h4>
                        <p class="font-bold text-gray-500 italic text-sm">Bagikan pengalamanmu menjadi anggota Pramuka SMPN 2 Katapang melalui tagar <span class="text-pramuka-brown">#SatriaBatara</span> di Instagram.</p>
                        <a href="https://instagram.com" target="_blank" class="neubrutal-btn bg-white inline-flex mt-4"><i class="fab fa-instagram mr-2"></i> Follow IG Kami</a>
                    </div>
                    <i class="fab fa-instagram absolute -right-8 -bottom-8 text-9xl text-gray-50 group-hover:text-pramuka-yellow/20 transition-colors"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

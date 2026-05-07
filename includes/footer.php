<footer class="bg-black text-white border-t-8 border-pramuka-brown mt-20">
    <div class="container mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-24">
            
            <!-- About Section -->
            <div class="space-y-6">
                <div class="inline-block neubrutal-card bg-white p-3 rotate-[-3deg]">
                    <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg?v=3" alt="Logo" class="h-12 w-12">
                </div>
                <h3 class="text-3xl font-black uppercase italic tracking-tighter">BARISAN <span class="text-pramuka-yellow">SATRIA BATARA</span></h3>
                <p class="font-bold text-gray-400 leading-relaxed italic">
                    "Membentuk karakter generasi muda yang unggul, mandiri, dan berjiwa satria melalui pendidikan Kepramukaan di pangkalan SMPN 2 Katapang."
                </p>
                <div class="flex gap-4">
                    <?php if(!empty($profil['instagram']) && $profil['instagram'] !== '#'): ?>
                    <a href="<?= $profil['instagram'] ?>" target="_blank" class="w-12 h-12 bg-pramuka-yellow text-black border-4 border-white flex items-center justify-center text-xl hover:-translate-y-1 transition-transform">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php if(!empty($profil['facebook']) && $profil['facebook'] !== '#'): ?>
                    <a href="<?= $profil['facebook'] ?>" target="_blank" class="w-12 h-12 bg-pramuka-yellow text-black border-4 border-white flex items-center justify-center text-xl hover:-translate-y-1 transition-transform">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php if(!empty($profil['youtube']) && $profil['youtube'] !== '#'): ?>
                    <a href="<?= $profil['youtube'] ?>" target="_blank" class="w-12 h-12 bg-pramuka-yellow text-black border-4 border-white flex items-center justify-center text-xl hover:-translate-y-1 transition-transform">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <?php endif; ?>

                    <?php if(!empty($profil['tiktok']) && $profil['tiktok'] !== '#'): ?>
                    <a href="<?= $profil['tiktok'] ?>" target="_blank" class="w-12 h-12 bg-pramuka-yellow text-black border-4 border-white flex items-center justify-center text-xl hover:-translate-y-1 transition-transform">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="space-y-8">
                <h4 class="text-2xl font-black uppercase border-b-4 border-pramuka-yellow inline-block">Tautan Cepat</h4>
                <ul class="space-y-4 font-black uppercase tracking-widest text-sm">
                    <li><a href="<?= SITE_URL ?>/pages/profil.php" class="hover:text-pramuka-yellow transition-colors italic flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Tentang Kami</a></li>
                    <li><a href="<?= SITE_URL ?>/pages/kegiatan.php" class="hover:text-pramuka-yellow transition-colors italic flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Agenda Kegiatan</a></li>
                    <li><a href="<?= SITE_URL ?>/pages/prestasi.php" class="hover:text-pramuka-yellow transition-colors italic flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Galeri Prestasi</a></li>
                    <li><a href="<?= SITE_URL ?>/pages/kontak.php" class="hover:text-pramuka-yellow transition-colors italic flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Aspirasi & Saran</a></li>
                </ul>
            </div>

            <!-- Affiliation Logos -->
            <div class="space-y-8 lg:pl-12">
                <h4 class="text-2xl font-black uppercase border-b-4 border-pramuka-yellow inline-block italic">Dukungan Organisasi</h4>
                <div class="flex flex-wrap gap-4 items-center pt-2">
                    <!-- Logo WOSM -->
                    <div class="bg-white w-14 h-14 border-2 border-black shadow-[4px_4px_0px_0px_rgba(255,215,0,1)] hover:-translate-y-1 transition-transform cursor-help flex items-center justify-center p-1" title="World Organization of the Scout Movement">
                        <img src="<?= SITE_URL ?>/assets/images/logo-wosm.png" alt="WOSM" class="max-h-full max-w-full object-contain">
                    </div>
                    <!-- Logo Pramuka -->
                    <div class="bg-white w-14 h-14 border-2 border-black shadow-[4px_4px_0px_0px_rgba(255,215,0,1)] hover:-translate-y-1 transition-transform cursor-help flex items-center justify-center p-1" title="Gerakan Pramuka Indonesia">
                        <img src="<?= SITE_URL ?>/assets/images/logo-pramuka.jpg" alt="Gerakan Pramuka" class="max-h-full max-w-full object-contain">
                    </div>
                    <!-- Logo Sekolah -->
                    <div class="bg-white w-14 h-14 border-2 border-black shadow-[4px_4px_0px_0px_rgba(255,215,0,1)] hover:-translate-y-1 transition-transform cursor-help flex items-center justify-center p-1" title="SMPN 2 Katapang">
                        <img src="<?= SITE_URL ?>/assets/images/logo-sekolah.jpg" alt="SMPN 2 Katapang" class="max-h-full max-w-full object-contain">
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-20 pt-8 border-t-4 border-gray-800 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="font-black uppercase text-sm tracking-tighter">
                &copy; <?= date('Y') ?> <span class="bg-pramuka-yellow text-black px-2 mx-1 italic">PRAMUKA SMPN 2 KATAPANG</span> All Rights Reserved.
            </p>
            <div class="flex gap-8 font-black uppercase text-[10px] tracking-[0.2em] text-gray-500 italic">
                <span>Terms of Service</span>
                <span>Privacy Policy</span>
            </div>
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
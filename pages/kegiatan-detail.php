<?php
require_once '../includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$k = $conn->query("SELECT * FROM kegiatan WHERE id=$id")->fetch_assoc();
if (!$k) { header('Location: ' . SITE_URL . '/pages/kegiatan.php'); exit(); }
$conn->query("UPDATE kegiatan SET views=views+1 WHERE id=$id");
$pageTitle = $k['judul'];
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-yellow border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        <h2 class="text-4xl md:text-6xl font-black text-black uppercase tracking-tighter italic leading-none max-w-4xl">
            <?= htmlspecialchars($k['judul']) ?>
        </h2>
        <div class="flex items-center gap-4 mt-8 font-black uppercase text-sm tracking-widest text-black/80">
            <a href="<?= SITE_URL ?>" class="hover:underline">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <a href="kegiatan.php" class="hover:underline">Kegiatan</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="underline decoration-4 underline-offset-4 decoration-black">Detail Agenda</span>
        </div>
    </div>
    <!-- Decorative -->
    <div class="absolute top-10 right-10 w-24 h-24 bg-pramuka-brown border-4 border-black rotate-12 opacity-30"></div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6 max-w-5xl">
        <div class="space-y-12">
            
            <?php if ($k['foto']): ?>
            <div class="neubrutal-card bg-white p-4 rotate-[1deg]">
                <img src="<?= SITE_URL ?>/assets/images/kegiatan/<?= htmlspecialchars($k['foto']) ?>" alt="<?= htmlspecialchars($k['judul']) ?>" class="w-full border-4 border-black h-[500px] object-cover">
            </div>
            <?php endif; ?>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-3 space-y-10">
                    <div class="flex flex-wrap gap-6 py-6 border-y-4 border-black font-black uppercase text-xs tracking-widest italic">
                        <span class="bg-pramuka-red text-white border-2 border-black px-3 py-1 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                            <?= strtoupper($k['kategori']) ?>
                        </span>
                        <?php if ($k['tanggal']): ?><span class="flex items-center gap-2"><i class="fas fa-calendar-alt text-pramuka-brown"></i> <?= date('d F Y', strtotime($k['tanggal'])) ?></span><?php endif; ?>
                        <?php if ($k['lokasi']): ?><span class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-pramuka-red"></i> <?= htmlspecialchars($k['lokasi']) ?></span><?php endif; ?>
                        <span class="flex items-center gap-2 ml-auto"><i class="fas fa-eye text-blue-600"></i> <?= $k['views'] ?> Dilihat</span>
                    </div>

                    <div class="prose prose-xl max-w-none font-bold text-gray-700 leading-loose italic space-y-8">
                        <?= nl2br(htmlspecialchars($k['deskripsi'] ?? '')) ?>
                    </div>
                </div>

                <!-- Sidebar Info Card -->
                <aside class="space-y-8">
                    <div class="neubrutal-card bg-pramuka-krem p-8 space-y-6 rotate-[-2deg]">
                        <h4 class="font-black uppercase italic border-b-4 border-black pb-2 text-sm">Status Kegiatan</h4>
                        <div class="space-y-4">
                            <div class="bg-white border-2 border-black p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                                <p class="text-[10px] font-black uppercase opacity-40">Terlaksana Pada</p>
                                <p class="font-black italic text-sm"><?= date('l, d M Y', strtotime($k['tanggal'])) ?></p>
                            </div>
                            <div class="bg-black text-white border-2 border-black p-4 shadow-[4px_4px_0px_0px_rgba(255,215,0,1)]">
                                <p class="text-[10px] font-black uppercase opacity-60">Lokasi Utama</p>
                                <p class="font-black italic text-sm"><?= htmlspecialchars($k['lokasi'] ?? 'Pangkalan Sekolah') ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="neubrutal-card bg-pramuka-red text-white p-6 text-center rotate-[3deg]">
                        <p class="font-black italic text-xs leading-loose tracking-widest uppercase italic">"Scout Today,<br>Leader Tomorrow"</p>
                    </div>
                </aside>
            </div>

            <div class="pt-12 border-t-8 border-black flex justify-center">
                <a href="kegiatan.php" class="neubrutal-btn bg-white inline-flex items-center gap-4">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Agenda
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

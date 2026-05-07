<?php
require_once '../includes/header.php';
$slug = sanitize($conn, $_GET['slug'] ?? '');
$b = $conn->query("SELECT * FROM berita WHERE slug='$slug' AND published=1 LIMIT 1")->fetch_assoc();
if (!$b) { header('Location: ' . SITE_URL . '/pages/berita.php'); exit(); }
$conn->query("UPDATE berita SET views=views+1 WHERE id={$b['id']}");
$pageTitle = $b['judul'];
$berita_lain = $conn->query("SELECT id, judul, slug, created_at FROM berita WHERE published=1 AND id!={$b['id']} ORDER BY created_at DESC LIMIT 4");
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-brown border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        <h2 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter italic leading-none max-w-4xl">
            <?= htmlspecialchars($b['judul']) ?>
        </h2>
        <div class="flex items-center gap-4 mt-8 font-black uppercase text-sm tracking-widest text-white/80">
            <a href="<?= SITE_URL ?>" class="hover:text-pramuka-yellow">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <a href="berita.php" class="hover:text-pramuka-yellow">Berita</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-pramuka-yellow">Detail</span>
        </div>
    </div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16 items-start">
            
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-12">
                <?php if ($b['foto']): ?>
                <div class="neubrutal-card bg-white p-4 rotate-[-1deg]">
                    <img src="<?= SITE_URL ?>/assets/images/berita/<?= htmlspecialchars($b['foto']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>" class="w-full border-4 border-black h-[450px] object-cover">
                </div>
                <?php endif; ?>

                <div class="flex flex-wrap gap-6 py-6 border-y-4 border-black font-black uppercase text-xs tracking-widest italic">
                    <?php if ($b['kategori']): ?>
                    <span class="bg-pramuka-yellow border-2 border-black px-3 py-1 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                        <?= htmlspecialchars($b['kategori']) ?>
                    </span>
                    <?php endif; ?>
                    <span class="flex items-center gap-2"><i class="fas fa-user-circle text-pramuka-brown"></i> <?= htmlspecialchars($b['penulis'] ?? 'Admin') ?></span>
                    <span class="flex items-center gap-2"><i class="fas fa-calendar-alt text-pramuka-red"></i> <?= date('d F Y', strtotime($b['created_at'])) ?></span>
                    <span class="flex items-center gap-2 ml-auto"><i class="fas fa-eye text-blue-600"></i> <?= $b['views'] ?> Dilihat</span>
                </div>

                <div class="prose prose-xl max-w-none font-bold text-gray-700 leading-loose italic space-y-8">
                    <?= nl2br(htmlspecialchars($b['konten'])) ?>
                </div>

                <div class="pt-12 border-t-8 border-black">
                    <a href="berita.php" class="neubrutal-btn bg-white inline-flex items-center gap-4">
                        <i class="fas fa-arrow-left"></i> Kembali ke List Berita
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="space-y-12 lg:sticky lg:top-32">
                <div class="neubrutal-card bg-pramuka-yellow p-8 space-y-8 rotate-[2deg]">
                    <h3 class="text-2xl font-black uppercase italic border-b-4 border-black pb-4 inline-block">Berita Lainnya</h3>
                    <div class="space-y-6">
                        <?php if ($berita_lain->num_rows > 0): while ($bl = $berita_lain->fetch_assoc()): ?>
                        <a href="berita-detail.php?slug=<?= urlencode($bl['slug']) ?>" class="block group space-y-2 border-b-2 border-black pb-4 hover:translate-x-2 transition-transform">
                            <h4 class="font-black uppercase text-sm italic group-hover:text-pramuka-brown leading-tight"><?= htmlspecialchars($bl['judul']) ?></h4>
                            <span class="block text-[10px] font-bold text-black/60"><?= date('d M Y', strtotime($bl['created_at'])) ?></span>
                        </a>
                        <?php endwhile; endif; ?>
                    </div>
                    <a href="berita.php" class="neubrutal-btn-sm bg-black text-white w-full uppercase py-3">Lihat Semua</a>
                </div>

                <div class="neubrutal-card bg-white p-8 text-center space-y-4">
                    <h4 class="font-black uppercase italic text-sm">Bagikan Artikel</h4>
                    <div class="flex justify-center gap-4">
                        <a href="#" class="w-10 h-10 bg-blue-600 text-white border-2 border-black flex items-center justify-center shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-sky-400 text-white border-2 border-black flex items-center justify-center shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-green-500 text-white border-2 border-black flex items-center justify-center shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

<?php
$pageTitle = 'Berita & Artikel';
require_once '../includes/header.php';
$perPage = 9;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$total = $conn->query("SELECT COUNT(*) as c FROM berita WHERE published=1")->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);
$berita = $conn->query("SELECT * FROM berita WHERE published=1 ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-brown border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10 text-center text-white">
        <h2 class="text-6xl md:text-8xl font-black uppercase tracking-tighter italic">Berita & <span class="bg-pramuka-yellow text-black px-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(255,255,255,1)]">Artikel</span></h2>
        <div class="flex items-center justify-center gap-4 mt-8 font-black uppercase text-sm tracking-widest">
            <a href="<?= SITE_URL ?>" class="hover:text-pramuka-yellow">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="text-pramuka-yellow underline decoration-4 underline-offset-8">Berita</span>
        </div>
    </div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        <?php if ($berita->num_rows > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php while ($b = $berita->fetch_assoc()): ?>
            <div class="neubrutal-card bg-white group hover:-translate-y-2 flex flex-col">
                <div class="h-64 overflow-hidden border-b-4 border-black relative bg-gray-200">
                    <?php if (!empty($b['foto'])): ?>
                        <img src="<?= SITE_URL ?>/assets/images/berita/<?= htmlspecialchars($b['foto']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-6xl text-black/10"><i class="fas fa-newspaper"></i></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($b['kategori'])): ?>
                    <span class="absolute top-4 left-4 bg-pramuka-yellow border-2 border-black px-3 py-1 font-black text-[10px] uppercase shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                        <?= strtoupper($b['kategori']) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <div class="p-8 space-y-6 flex-1 flex flex-col">
                    <div class="space-y-4 flex-1">
                        <div class="flex items-center gap-2 font-black text-xs uppercase tracking-widest text-pramuka-brown italic">
                            <i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($b['created_at'])) ?>
                        </div>
                        <h3 class="text-2xl font-black uppercase tracking-tight leading-none group-hover:text-pramuka-brown transition-colors italic line-clamp-2"><?= htmlspecialchars($b['judul']) ?></h3>
                        <p class="font-bold text-gray-600 line-clamp-3 text-sm italic">
                            <?= htmlspecialchars(substr($b['ringkasan'] ?? strip_tags($b['konten'] ?? ''), 0, 120)) ?>...
                        </p>
                    </div>

                    <div class="pt-6 border-t-4 border-black flex justify-between items-center">
                        <span class="font-black text-[10px] uppercase italic text-gray-500">
                            <i class="fas fa-user-edit mr-1"></i> <?= htmlspecialchars($b['penulis'] ?? 'Admin') ?>
                        </span>
                        <a href="berita-detail.php?slug=<?= urlencode($b['slug'] ?? '') ?>" class="neubrutal-btn-sm bg-pramuka-yellow hover:bg-black hover:text-white px-3 py-2">
                            Baca Selengkapnya <i class="fas fa-arrow-right text-[8px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-20 flex justify-center gap-4">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page-1 ?>" class="neubrutal-btn-sm bg-white hover:bg-pramuka-yellow w-12 h-12 flex items-center justify-center"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="neubrutal-btn-sm <?= ($i == $page) ? 'bg-black text-white' : 'bg-white hover:bg-pramuka-yellow' ?> w-12 h-12 flex items-center justify-center font-black">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page+1 ?>" class="neubrutal-btn-sm bg-white hover:bg-pramuka-yellow w-12 h-12 flex items-center justify-center"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="neubrutal-card bg-white p-20 text-center space-y-6">
            <i class="fas fa-newspaper text-8xl text-pramuka-brown opacity-10"></i>
            <h3 class="text-3xl font-black uppercase italic">Belum Ada Berita</h3>
            <p class="font-bold text-gray-500 italic">Kabar terbaru dari pangkalan SMPN 2 Katapang sedang disiapkan.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

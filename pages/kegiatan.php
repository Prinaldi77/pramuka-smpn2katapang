<?php
$pageTitle = 'Agenda & Kegiatan';
require_once '../includes/header.php';

$perPage = 9;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$kategori = sanitize($conn, $_GET['kategori'] ?? '');

$where = $kategori ? "WHERE kategori='$kategori'" : '';
$total = $conn->query("SELECT COUNT(*) as c FROM kegiatan $where")->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);
$kegiatan = $conn->query("SELECT * FROM kegiatan $where ORDER BY tanggal DESC LIMIT $perPage OFFSET $offset");
?>

<!-- Neubrutal Header -->
<header class="bg-pramuka-yellow border-b-8 border-black py-20 relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-6xl md:text-8xl font-black text-black uppercase tracking-tighter italic">Agenda <span class="bg-white px-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">Kegiatan</span></h2>
        <div class="flex items-center justify-center gap-4 mt-8 font-black uppercase text-sm tracking-widest">
            <a href="<?= SITE_URL ?>" class="hover:underline">Beranda</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="underline decoration-4 underline-offset-8">Kegiatan</span>
        </div>
    </div>
    <!-- Decorative -->
    <div class="absolute top-10 left-10 w-24 h-24 bg-pramuka-brown border-4 border-black -rotate-12 opacity-30"></div>
    <div class="absolute bottom-5 right-10 w-40 h-12 bg-pramuka-red border-4 border-black rotate-6 opacity-30"></div>
</header>

<section class="py-24">
    <div class="container mx-auto px-6">
        <!-- Neubrutal Filter -->
        <div class="flex flex-wrap gap-4 mb-16 justify-center">
            <?php 
            $kategoriList = ['', 'latihan', 'perlombaan', 'kemah', 'sosial', 'lainnya'];
            $labelList = ['Semua', 'Latihan Rutin', 'Perlombaan', 'Perkemahan', 'Aksi Sosial', 'Lainnya'];
            foreach($kategoriList as $i => $kat): 
                $isActive = $kategori === $kat;
            ?>
            <a href="?kategori=<?= $kat ?>" class="neubrutal-btn-sm <?= $isActive ? 'bg-black text-white' : 'bg-white text-black' ?>">
                <?= $labelList[$i] ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if ($kegiatan->num_rows > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php while ($k = $kegiatan->fetch_assoc()): ?>
            <div class="neubrutal-card bg-white group hover:-translate-y-2">
                <!-- Foto Container -->
                <div class="h-64 overflow-hidden border-b-4 border-black relative bg-gray-200">
                    <?php if ($k['foto']): ?>
                        <img src="<?= SITE_URL ?>/assets/images/kegiatan/<?= htmlspecialchars($k['foto']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-6xl text-black/10"><i class="fas fa-campground"></i></div>
                    <?php endif; ?>
                    
                    <span class="absolute top-4 right-4 bg-pramuka-yellow border-2 border-black px-3 py-1 font-black text-[10px] uppercase shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                        <?= strtoupper($k['kategori']) ?>
                    </span>
                </div>

                <!-- Konten -->
                <div class="p-8 space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 font-black text-xs uppercase tracking-widest text-pramuka-brown italic bg-pramuka-yellow/20 inline-block px-2">
                            <i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($k['tanggal'])) ?>
                        </div>
                        <h3 class="text-2xl font-black uppercase tracking-tight leading-none group-hover:text-pramuka-brown transition-colors italic"><?= htmlspecialchars($k['judul']) ?></h3>
                        <p class="font-bold text-gray-600 line-clamp-3 text-sm italic">
                            <?= htmlspecialchars(substr($k['deskripsi'] ?? '', 0, 100)) ?>...
                        </p>
                    </div>

                    <div class="pt-6 border-t-4 border-black flex justify-between items-center">
                        <span class="font-black text-[10px] uppercase italic text-gray-500 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-pramuka-red"></i> <?= htmlspecialchars($k['lokasi'] ?? '-') ?>
                        </span>
                        <a href="kegiatan-detail.php?id=<?= $k['id'] ?>" class="neubrutal-btn-sm bg-white hover:bg-black hover:text-white px-2 py-1 text-[10px]">
                            Detail <i class="fas fa-chevron-right text-[8px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-20 flex justify-center gap-4">
            <?php for ($i = 1; $i <= $totalPages; $i++): 
                $isCurr = ($i == $page);
            ?>
                <a href="?page=<?= $i ?>&kategori=<?= $kategori ?>" class="neubrutal-btn-sm <?= $isCurr ? 'bg-black text-white' : 'bg-white hover:bg-pramuka-yellow' ?> w-12 h-12 flex items-center justify-center font-black">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="neubrutal-card bg-white p-20 text-center space-y-6">
            <i class="fas fa-calendar-times text-8xl text-pramuka-red opacity-10"></i>
            <h3 class="text-3xl font-black uppercase italic">Belum Ada Agenda</h3>
            <p class="font-bold text-gray-500 italic max-w-md mx-auto">Jadwal kegiatan untuk kategori ini sedang dalam tahap penyusunan oleh pengurus Gugus Depan.</p>
            <a href="kegiatan.php" class="neubrutal-btn bg-pramuka-yellow inline-flex">Tampilkan Semua</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

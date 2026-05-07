<?php
$pageTitle = 'Galeri Foto';
require_once '../includes/header.php';
$kat = sanitize($conn, $_GET['kategori'] ?? '');
$where = $kat ? "WHERE kategori='$kat'" : '';
$galeri = $conn->query("SELECT * FROM galeri $where ORDER BY urutan ASC, created_at DESC");
$kategoriList = $conn->query("SELECT DISTINCT kategori FROM galeri WHERE kategori IS NOT NULL ORDER BY kategori");
?>

<!-- Premium Page Banner -->
<section class="hero" style="padding: 140px 0 60px; min-height: auto;">
    <div class="container">
        <div class="hero-content animate-fade">
            <div class="hero-badge">Dokumentasi Visual</div>
            <h2 style="font-size: 40px;">Galeri Kegiatan</h2>
            <div style="display: flex; gap: 12px; font-size: 14px; margin-top: 12px;">
                <a href="<?= SITE_URL ?>" style="color: var(--p-gold-400);">Beranda</a>
                <span style="opacity: 0.5;">/</span>
                <span>Galeri</span>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <!-- Modern Filter -->
        <?php if ($kategoriList->num_rows > 0): ?>
        <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 60px; justify-content: center;" class="animate-fade">
            <a href="?kategori=" class="nav-link" style="padding: 12px 24px; border-radius: 50px; font-weight: 700; border: 2px solid <?= !$kat ? 'var(--p-emerald-600)' : 'var(--p-slate-100)' ?>; background: <?= !$kat ? 'var(--p-emerald-50)' : 'white' ?>; color: <?= !$kat ? 'var(--p-emerald-800)' : 'var(--p-slate-500)' ?>;">
                Semua Koleksi
            </a>
            <?php while ($k = $kategoriList->fetch_assoc()): 
                $isActive = $kat === $k['kategori'];
            ?>
            <a href="?kategori=<?= urlencode($k['kategori']) ?>" class="nav-link" style="padding: 12px 24px; border-radius: 50px; font-weight: 700; border: 2px solid <?= $isActive ? 'var(--p-emerald-600)' : 'var(--p-slate-100)' ?>; background: <?= $isActive ? 'var(--p-emerald-50)' : 'white' ?>; color: <?= $isActive ? 'var(--p-emerald-800)' : 'var(--p-slate-500)' ?>;">
                <?= htmlspecialchars($k['kategori']) ?>
            </a>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>

        <?php if ($galeri->num_rows > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;" class="animate-fade">
            <?php while ($g = $galeri->fetch_assoc()): ?>
            <div class="galeri-item animate-fade" style="position: relative; border-radius: 20px; overflow: hidden; cursor: pointer; aspect-ratio: 1/1; box-shadow: var(--s-soft);">
                <img src="<?= SITE_URL ?>/assets/images/galeri/<?= htmlspecialchars($g['foto']) ?>" alt="<?= htmlspecialchars($g['judul']) ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; transition: var(--t-smooth);">
                <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(2, 44, 34, 0.8), transparent); opacity: 0; transition: var(--t-smooth); display: flex; flex-direction: column; justify-content: flex-end; padding: 24px;" class="galeri-overlay">
                    <p style="color: white; font-weight: 800; font-size: 14px; margin-bottom: 4px;"><?= htmlspecialchars($g['judul']) ?></p>
                    <span style="color: var(--p-gold-400); font-size: 11px; font-weight: 700; text-transform: uppercase;"><?= htmlspecialchars($g['kategori']) ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="premium-card animate-fade" style="text-align: center; padding: 100px 20px;">
            <div style="font-size: 60px; margin-bottom: 24px; opacity: 0.2;">📸</div>
            <h3 style="font-size: 24px; font-weight: 800; color: var(--p-emerald-950);">Galeri Masih Kosong</h3>
            <p style="color: var(--p-slate-500); margin-top: 12px;">Foto dokumentasi akan segera ditambahkan oleh admin.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
    .galeri-item:hover img { transform: scale(1.1); }
    .galeri-item:hover .galeri-overlay { opacity: 1; }
</style>

<?php require_once '../includes/footer.php'; ?>

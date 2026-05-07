<?php
$pageTitle = 'Pembina Pramuka';
require_once '../includes/header.php';

// Ambil data pembina dan kelompokkan berdasarkan kategori
$pembina_query = $conn->query("SELECT * FROM pembina WHERE aktif=1 ORDER BY kategori_pembina ASC, urutan ASC");
$pembina_groups = [];
while ($p = $pembina_query->fetch_assoc()) {
    $pembina_groups[$p['kategori_pembina']][] = $p;
}
?>

<!-- Premium Page Banner -->
<section class="hero" style="padding: 140px 0 60px; min-height: auto;">
    <div class="container">
        <div class="hero-content animate-fade">
            <div class="hero-badge">Struktur Organisasi</div>
            <h2 style="font-size: 40px;">Pembimbing Kami</h2>
            <div style="display: flex; gap: 12px; font-size: 14px; margin-top: 12px;">
                <a href="<?= SITE_URL ?>" style="color: var(--p-gold-400);">Beranda</a>
                <span style="opacity: 0.5;">/</span>
                <span>Pembina</span>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <?php if (empty($pembina_groups)): ?>
            <div class="empty-state animate-fade"><i class="fas fa-users"></i><h3>Data pembina belum tersedia</h3></div>
        <?php else: ?>
            <?php foreach ($pembina_groups as $kategori => $members): ?>
                <div class="animate-fade" style="margin-bottom: 80px;">
                    <div class="section-title" style="text-align: left; margin-bottom: 40px; border-left: 5px solid var(--p-gold-500); padding-left: 24px;">
                        <h3 style="font-size: 26px; font-weight: 800; color: var(--p-emerald-950);"><?= htmlspecialchars($kategori) ?></h3>
                        <p style="color: var(--p-slate-500); font-size: 15px;">Daftar pembimbing dalam kategori ini</p>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 32px;">
                        <?php foreach ($members as $p): ?>
                        <div class="premium-card" style="padding: 0; overflow: hidden; border: none;">
                            <div style="height: 320px; background: var(--p-emerald-50); position: relative;">
                                <?php if ($p['foto']): ?>
                                <img src="<?= SITE_URL ?>/assets/images/pembina/<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 80px; color: var(--p-emerald-200);">👤</div>
                                <?php endif; ?>
                            </div>
                            <div style="padding: 28px; text-align: center; background: white;">
                                <h4 style="font-size: 19px; font-weight: 800; color: var(--p-emerald-950); margin-bottom: 4px;"><?= htmlspecialchars($p['nama']) ?></h4>
                                <p style="font-size: 12px; color: var(--p-emerald-600); font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px;"><?= htmlspecialchars($p['jabatan']) ?></p>
                                <?php if ($p['nip']): ?>
                                    <div style="font-size: 11px; background: var(--p-slate-50); padding: 5px 12px; border-radius: 8px; display: inline-block; color: var(--p-slate-500); font-weight: 600;">NIP: <?= htmlspecialchars($p['nip']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

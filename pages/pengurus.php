<?php
$pageTitle = 'Struktur Organisasi';
require_once '../includes/header.php';

// Fetch All Active Pengurus
$pengurus_raw = $conn->query("SELECT * FROM pengurus WHERE aktif=1 ORDER BY urutan ASC, id ASC");
$levels = [];

// Hierarchy Mapping based on keywords in Jabatan
function getHierarchyLevel($jabatan) {
    $j = strtolower($jabatan);
    if (strpos($j, 'mabigus') !== false || strpos($j, 'kamabi') !== false) return 1;
    if (strpos($j, 'pembina') !== false || strpos($j, 'ketua gugus') !== false) return 2;
    if (strpos($j, 'pratama') !== false || strpos($j, 'pemimpin regu utama') !== false) return 3;
    if (strpos($j, 'sekretaris') !== false || strpos($j, 'bendahara') !== false) return 4;
    return 5; // Others
}

while($p = $pengurus_raw->fetch_assoc()) {
    $level = getHierarchyLevel($p['jabatan']);
    $levels[$level][] = $p;
}
ksort($levels);
?>


<style>
    .org-tree {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3rem;
        padding: 4rem 1rem;
    }
    .org-level {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
        width: 100%;
        position: relative;
    }
    /* Connecting lines for desktop */
    @media (min-width: 1024px) {
        .org-level:not(:last-child)::after {
            content: '';
            position: absolute;
            bottom: -1.5rem;
            left: 50%;
            width: 4px;
            height: 1.5rem;
            background: black;
            transform: translateX(-50%);
        }
        .org-level:not(:first-child)::before {
            content: '';
            position: absolute;
            top: -1.5rem;
            left: 50%;
            width: 4px;
            height: 1.5rem;
            background: black;
            transform: translateX(-50%);
        }
    }
    .org-card {
        @apply neubrutal-card bg-white p-4 w-64 text-center relative hover:scale-105 transition-transform;
        border-width: 4px;
    }
    .org-card::before {
        content: '';
        position: absolute;
        top: -4px; left: -4px; right: -4px; bottom: -4px;
        @apply border-4 border-black -z-10;
        transform: translate(6px, 6px);
    }
    .jabatan-tag {
        @apply bg-pramuka-red text-white px-3 py-1 text-[10px] font-black uppercase tracking-widest border-2 border-black mb-3 inline-block;
    }
</style>

<section class="py-12 bg-pramuka-krem min-h-screen">
    <div class="container mx-auto px-6">
        <!-- Reference Style Header -->
        <div class="neubrutal-card bg-white p-8 mb-16 text-center border-b-8 border-black relative overflow-hidden">
            <div class="flex justify-between items-center mb-6 px-4 md:px-12">
                <img src="<?= SITE_URL ?>/assets/images/LOGO-BSB.jpg" class="h-16 md:h-24 grayscale border-2 border-black p-2 bg-white rotate-[-6deg] shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                <div class="space-y-1">
                    <h2 class="text-xl md:text-3xl font-black uppercase tracking-tight italic">Struktur Organisasi Gerakan Pramuka</h2>
                    <p class="text-xs md:text-sm font-bold uppercase tracking-widest text-pramuka-brown italic"><?= htmlspecialchars($profil['nama_gudep'] ?? 'SMPN 2 KATAPANG') ?></p>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em]">Tahun Ajaran <?= date('Y') ?>/<?= date('Y')+1 ?></p>
                </div>
                <div class="hidden md:block">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/WOSM_Logo.svg/1200px-WOSM_Logo.svg.png" class="h-20 opacity-20 grayscale">
                </div>
            </div>
            <div class="h-1 bg-black w-full"></div>
        </div>

        <!-- Hierarchical Tree -->
        <div class="org-tree">
            <?php if(empty($levels)): ?>
                <div class="py-20 text-center opacity-30">
                    <i class="fas fa-sitemap text-9xl mb-6"></i>
                    <p class="font-black uppercase tracking-widest italic">Struktur belum dikonfigurasi.</p>
                </div>
            <?php else: ?>
                <?php foreach($levels as $level_id => $members): ?>
                <div class="org-level" data-level="<?= $level_id ?>">
                    <?php foreach($members as $m): ?>
                    <div class="org-card p-0 overflow-hidden group">
                        <!-- Header Box (Jabatan) -->
                        <div class="bg-pramuka-red text-white p-3 border-b-4 border-black group-hover:bg-black transition-colors">
                            <span class="font-black uppercase text-[10px] tracking-widest italic"><?= htmlspecialchars($m['jabatan']) ?></span>
                        </div>
                        <!-- Body Box (Nama & Foto) -->
                        <div class="p-6">
                            <div class="aspect-square w-20 h-20 mx-auto mb-4 border-4 border-black overflow-hidden bg-gray-100 rotate-3 group-hover:rotate-0 transition-transform">
                                <?php if($m['foto']): ?>
                                    <img src="<?= SITE_URL ?>/assets/images/pengurus/<?= $m['foto'] ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                        <i class="fas fa-user text-3xl text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h4 class="font-black uppercase text-sm leading-tight italic tracking-tighter mb-1"><?= htmlspecialchars($m['nama']) ?></h4>
                            <p class="text-[10px] font-bold text-gray-400 uppercase italic"><?= htmlspecialchars($m['kelas'] ?: 'PASUKAN') ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>


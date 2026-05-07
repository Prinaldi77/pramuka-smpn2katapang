<?php
$pageTitle = 'Pesan Masuk';
require_once '../includes/header.php';

if (isset($_GET['delete'])) { $conn->query("DELETE FROM pesan WHERE id=" . (int)$_GET['delete']); header('Location: pesan.php?success=deleted'); exit(); }
if (isset($_GET['read'])) {
    $conn->query("UPDATE pesan SET dibaca=1 WHERE id=" . (int)$_GET['read']);
    $detail = $conn->query("SELECT * FROM pesan WHERE id=" . (int)$_GET['read'])->fetch_assoc();
}

$success = isset($_GET['success']) ? 'Pesan berhasil dihapus.' : '';
$pesan = $conn->query("SELECT * FROM pesan ORDER BY created_at DESC");
?>
<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>

<?php if (isset($detail)): ?>
<div class="card" style="margin-bottom: 24px;">
    <div class="card-header">
        <h3>Detail Pesan</h3>
        <a href="pesan.php" class="btn btn-sm" style="background:#E9ECEF;">Kembali</a>
    </div>
    <div class="card-body">
        <table style="width:auto;">
            <tr><td style="padding: 6px 16px 6px 0; color:#6C757D; font-weight:600;">Dari</td><td><?= htmlspecialchars($detail['nama']) ?></td></tr>
            <tr><td style="padding: 6px 16px 6px 0; color:#6C757D; font-weight:600;">Email</td><td><?= htmlspecialchars($detail['email'] ?? '-') ?></td></tr>
            <tr><td style="padding: 6px 16px 6px 0; color:#6C757D; font-weight:600;">Subjek</td><td><?= htmlspecialchars($detail['subjek'] ?? '-') ?></td></tr>
            <tr><td style="padding: 6px 16px 6px 0; color:#6C757D; font-weight:600;">Waktu</td><td><?= date('d M Y H:i', strtotime($detail['created_at'])) ?></td></tr>
        </table>
        <div style="margin-top: 20px; padding: 16px; background: #F8F9FA; border-radius: 10px; font-size: 15px; line-height: 1.8;">
            <?= nl2br(htmlspecialchars($detail['pesan'])) ?>
        </div>
        <?php if ($detail['email']): ?>
        <div style="margin-top: 16px;">
            <a href="mailto:<?= htmlspecialchars($detail['email']) ?>" class="btn btn-primary"><i class="fas fa-reply"></i> Balas Email</a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="card"><div class="card-header"><h3>Semua Pesan Masuk</h3></div>
<div class="card-body" style="padding: 0;"><table>
    <thead><tr><th>Nama</th><th>Subjek</th><th>Waktu</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($pesan->num_rows > 0): while ($p = $pesan->fetch_assoc()): ?>
    <tr style="<?= !$p['dibaca'] ? 'font-weight: 600;' : '' ?>">
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= htmlspecialchars(substr($p['subjek'] ?? '(tanpa subjek)', 0, 50)) ?></td>
        <td style="font-size:13px;color:#6C757D;"><?= date('d M Y H:i', strtotime($p['created_at'])) ?></td>
        <td><span class="badge <?= $p['dibaca'] ? 'badge-green' : 'badge-red' ?>"><?= $p['dibaca'] ? 'Dibaca' : 'Baru' ?></span></td>
        <td>
            <a href="?read=<?= $p['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Lihat</a>
            <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pesan ini?')"><i class="fas fa-trash"></i></a>
        </td>
    </tr>
    <?php endwhile; else: ?><tr><td colspan="5" style="text-align:center;color:#6C757D;padding:24px;">Belum ada pesan masuk</td></tr><?php endif; ?>
    </tbody>
</table></div></div>
<?php require_once '../includes/footer.php'; ?>

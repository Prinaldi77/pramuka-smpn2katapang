<?php
$pageTitle = 'Kelola Siswa';
require_once '../includes/header.php';

$success = $error = '';
$edit = null;

// Handle CRUD Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nisn = sanitize($conn, $_POST['nisn'] ?? '');
    $nama = sanitize($conn, $_POST['nama'] ?? '');
    $kelas = sanitize($conn, $_POST['kelas'] ?? '');
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $aktif = (int)($_POST['aktif'] ?? 1);

    if ($id) {
        // UPDATE
        $sql = "UPDATE siswa SET nisn=?, nama=?, kelas=?, username=?, aktif=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssii", $nisn, $nama, $kelas, $username, $aktif, $id);
        
        if ($stmt->execute()) {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $conn->query("UPDATE siswa SET password='$hash' WHERE id=$id");
            }
            $success = "Data siswa berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui data: " . $conn->error;
        }
    } else {
        // CREATE
        if (empty($password)) {
            $error = "Password wajib diisi untuk siswa baru.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO siswa (nisn, nama, kelas, username, password, aktif) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $nisn, $nama, $kelas, $username, $hash, $aktif);
            if ($stmt->execute()) {
                $success = "Siswa berhasil ditambahkan.";
            } else {
                $error = "Gagal menambahkan siswa: " . $conn->error;
            }
        }
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM siswa WHERE id=$del_id");
    redirect('pembina/pages/siswa.php?status=deleted');
}

// EDIT DATA
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit = $conn->query("SELECT * FROM siswa WHERE id=$edit_id")->fetch_assoc();
}

$students = $conn->query("SELECT * FROM siswa ORDER BY aktif DESC, kelas ASC, nama ASC");
?>

<?php if($success || isset($_GET['status'])): ?>
<div style="background: #dcfce7; color: #166534; padding: 15px 25px; border-radius: 12px; margin-bottom: 30px; font-weight: 600; display: flex; align-items: center; gap: 10px; border: 1px solid #bbf7d0;">
    <i class="fas fa-check-circle"></i> <?= $success ?: 'Siswa telah dihapus.' ?>
</div>
<?php endif; ?>

<?php if($error): ?>
<div style="background: #fee2e2; color: #991b1b; padding: 15px 25px; border-radius: 12px; margin-bottom: 30px; font-weight: 600; display: flex; align-items: center; gap: 10px; border: 1px solid #fecaca;">
    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
</div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 400px 1fr; gap: 30px; align-items: start;">
    <!-- Form Section -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-user-plus" style="color: var(--pembina-primary); margin-right: 10px;"></i> <?= $edit ? 'Ubah Data Siswa' : 'Daftarkan Siswa' ?></h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 6px; display: block;">NISN</label>
                    <input type="text" name="nisn" required value="<?= $edit['nisn'] ?? '' ?>" placeholder="Contoh: 0081234567" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 6px; display: block;">NAMA LENGKAP</label>
                    <input type="text" name="nama" required value="<?= $edit['nama'] ?? '' ?>" placeholder="Nama lengkap siswa" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 6px; display: block;">KELAS</label>
                    <input type="text" name="kelas" required value="<?= $edit['kelas'] ?? '' ?>" placeholder="mis: VII-A" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 6px; display: block;">USERNAME</label>
                    <input type="text" name="username" required value="<?= $edit['username'] ?? '' ?>" placeholder="Username login" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 6px; display: block;">PASSWORD <?= $edit ? '(KOSONGKAN JIKA TIDAK GANTI)' : '' ?></label>
                    <input type="password" name="password" <?= $edit ? '' : 'required' ?> placeholder="••••••••" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 25px;">
                    <label style="font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 6px; display: block;">STATUS AKUN</label>
                    <select name="aktif" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        <option value="1" <?= ($edit['aktif']??1) == 1 ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= ($edit['aktif']??1) == 0 ? 'selected' : '' ?>>Non-Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-action primary" style="width: 100%; justify-content: center; height: 45px;">
                    <i class="fas fa-save"></i> <?= $edit ? 'Simpan Perubahan' : 'Tambah Anggota' ?>
                </button>
                <?php if ($edit): ?><a href="siswa.php" class="btn-action" style="width: 100%; justify-content: center; margin-top: 10px; background: #f1f5f9; color: #64748b;">Batal</a><?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-header">
            <h3>Daftar Seluruh Anggota</h3>
            <span class="badge" style="background: #f1f5f9; color: #64748b; border-radius: 20px;"><?= $students->num_rows ?> Anggota</span>
        </div>
        <div class="card-body" style="padding: 0;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">NISN</th>
                            <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Nama Lengkap</th>
                            <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Kelas</th>
                            <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Status</th>
                            <th style="padding: 18px 25px; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students->num_rows > 0): while($s = $students->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 18px 25px;"><code style="background: #f1f5f9; padding: 3px 6px; border-radius: 4px; font-size: 12px;"><?= $s['nisn'] ?></code></td>
                            <td style="padding: 18px 25px;">
                                <div style="font-weight: 700; color: #1e293b; font-size: 14px;"><?= htmlspecialchars($s['nama']) ?></div>
                                <div style="font-size: 11px; color: #94a3b8;">User: <?= htmlspecialchars($s['username']) ?></div>
                            </td>
                            <td style="padding: 18px 25px; font-size: 13px; font-weight: 600; color: #475569;"><?= htmlspecialchars($s['kelas']) ?></td>
                            <td style="padding: 18px 25px;">
                                <span style="font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; <?= $s['aktif'] ? 'background:#dcfce7; color:#166534; border:1px solid #bbf7d0;' : 'background:#fee2e2; color:#991b1b; border:1px solid #fecaca;' ?>">
                                    <?= $s['aktif'] ? 'AKTIF' : 'NON-AKTIF' ?>
                                </span>
                            </td>
                            <td style="padding: 18px 25px;">
                                <div style="display: flex; gap: 12px;">
                                    <a href="?edit=<?= $s['id'] ?>" style="color: var(--pembina-primary); font-size: 14px;"><i class="fas fa-edit"></i></a>
                                    <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Hapus siswa ini?')" style="color: #ef4444; font-size: 14px;"><i class="fas fa-trash-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 60px; color: #94a3b8;">Belum ada data siswa.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<?php
include_once "../controllers/StaffController.php";
$ctrl  = new StaffController();
$staff = $ctrl->staff->getAll();

$pageTitle = "Data Staff";
include_once "_header.php";
?>

<?php if (isset($_GET['success'])): ?>
    <div class="flash flash-success">✓ <?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Manajemen SDM</div>
        <h1>Data Staff</h1>
        <p>Kelola seluruh data pegawai yang terdaftar dalam sistem.</p>
    </div>
    <a href="staff_tambah.php" class="btn btn-gold">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Staff
    </a>
</div>

<div class="card">
    <div class="card-toolbar">
        <span class="card-title">Daftar Pegawai</span>
    </div>
    <?php if ($staff->num_rows === 0): ?>
        <div class="empty-state">
            <span class="eicon">◈</span>
            <h3>Belum ada data staff</h3>
            <p>Tambahkan staff pertama untuk memulai sistem rotasi.</p>
        </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Staff</th>
                <th>Departemen</th>
                <th>Posisi / Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($row = $staff->fetch_assoc()): ?>
            <tr>
                <td style="font-family:'Space Mono',monospace;font-size:.7rem;color:var(--text-mute)"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
                <td>
                    <div class="name-cell">
                        <div class="avatar"><?= strtoupper(mb_substr($row['nama'], 0, 2)) ?></div>
                        <span class="td-name"><?= htmlspecialchars($row['nama']) ?></span>
                    </div>
                </td>
                <td><span class="badge badge-dept"><?= htmlspecialchars($row['departemen']) ?></span></td>
                <td><span class="badge badge-pos"><?= htmlspecialchars($row['posisi']) ?></span></td>
                <td>
                    <div class="actions-cell">
                        <a href="staff_edit.php?id=<?= $row['id'] ?>" class="btn btn-edit btn-sm">✏ Edit</a>
                        <a href="../index.php?hapus_staff=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus staff ini? Semua data rotasinya juga akan terhapus.')">✕ Hapus</a>
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include_once "_footer.php"; ?>

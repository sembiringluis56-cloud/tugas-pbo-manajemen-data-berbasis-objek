<?php
include_once "../controllers/StaffController.php";
$ctrl   = new StaffController();
$rotasi = $ctrl->rotasi->getAll();

$pageTitle = "Jadwal Rotasi";
include_once "_header.php";
?>

<?php if (isset($_GET['success'])): ?>
    <div class="flash flash-success">✓ <?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Manajemen Rotasi</div>
        <h1>Jadwal Rotasi</h1>
        <p>Kelola dan pantau seluruh jadwal rotasi staff.</p>
    </div>
    <a href="rotasi_tambah.php" class="btn btn-gold">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Rotasi
    </a>
</div>

<div class="card">
    <div class="card-toolbar">
        <span class="card-title">Semua Rotasi</span>
    </div>
    <?php if ($rotasi->num_rows === 0): ?>
        <div class="empty-state">
            <span class="eicon">⇄</span>
            <h3>Belum ada jadwal rotasi</h3>
            <p>Buat jadwal rotasi pertama menggunakan tombol di atas.</p>
        </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Staff</th>
                <th>Dari Dept</th>
                <th>Ke Dept / Posisi</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($r = $rotasi->fetch_assoc()): ?>
            <tr>
                <td>
                    <div class="name-cell">
                        <div class="avatar"><?= strtoupper(mb_substr($r['nama'], 0, 2)) ?></div>
                        <div>
                            <div class="td-name"><?= htmlspecialchars($r['nama']) ?></div>
                            <div style="font-size:.73rem;color:var(--text-mute)"><?= htmlspecialchars($r['posisi_asal']) ?></div>
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-dept"><?= htmlspecialchars($r['dept_asal']) ?></span></td>
                <td>
                    <div class="td-name" style="font-size:.85rem"><?= htmlspecialchars($r['departemen_tujuan']) ?></div>
                    <div style="font-size:.73rem;color:var(--text-mute)"><?= htmlspecialchars($r['posisi_tujuan']) ?></div>
                </td>
                <td style="font-size:.8rem"><?= date('d M Y', strtotime($r['tanggal_mulai'])) ?></td>
                <td style="font-size:.8rem"><?= date('d M Y', strtotime($r['tanggal_selesai'])) ?></td>
                <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                <td>
                    <div class="actions-cell">
                        <a href="rotasi_edit.php?id=<?= $r['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                        <?php if ($r['status'] === 'aktif'): ?>
                        <a href="../index.php?selesai=<?= $r['id'] ?>" class="btn btn-complete btn-sm"
                           onclick="return confirm('Tandai sebagai selesai?')">✓</a>
                        <?php endif; ?>
                        <a href="../index.php?hapus_rotasi=<?= $r['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus rotasi ini?')">✕</a>
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include_once "_footer.php"; ?>

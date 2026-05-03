<?php
include_once "controllers/StaffController.php";
$ctrl = new StaffController();

// Handle delete staff
if (isset($_GET['hapus_staff'])) {
    $ctrl->staff->delete((int) $_GET['hapus_staff']);
    header("Location: index.php?success=Staff+berhasil+dihapus");
    exit;
}

// Handle delete rotasi
if (isset($_GET['hapus_rotasi'])) {
    $ctrl->rotasi->delete((int) $_GET['hapus_rotasi']);
    header("Location: index.php?success=Rotasi+berhasil+dihapus");
    exit;
}

// Handle complete rotasi
if (isset($_GET['selesai'])) {
    $r = $ctrl->rotasi->getById((int) $_GET['selesai'])->fetch_assoc();
    if ($r) {
        $ctrl->rotasi->update(
            $r['id'], $r['staff_id'], $r['departemen_tujuan'], $r['posisi_tujuan'],
            $r['tanggal_mulai'], $r['tanggal_selesai'], $r['keterangan'], 'selesai'
        );
    }
    header("Location: index.php?success=Rotasi+ditandai+selesai");
    exit;
}

$totalStaff    = $ctrl->staff->countAll();
$totalAktif    = $ctrl->rotasi->countActive();
$totalSelesai  = $ctrl->rotasi->countCompleted();
$recentRotasi  = $ctrl->rotasi->getAll();

chdir(__DIR__ . '/views');
$pageTitle = "Dashboard";
include_once "_header.php";
?>

<?php if (isset($_GET['success'])): ?>
    <div class="flash flash-success">✓ <?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Ikhtisar Sistem</div>
        <h1>Dashboard Rotasi</h1>
        <p>Pantau seluruh aktivitas rotasi staff secara real-time.</p>
    </div>
    <a href="rotasi_tambah.php" class="btn btn-gold">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Rotasi
    </a>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon gold">◈</div>
        <div>
            <div class="stat-num gold"><?= $totalStaff ?></div>
            <div class="stat-label">Total Staff</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">⇄</div>
        <div>
            <div class="stat-num green"><?= $totalAktif ?></div>
            <div class="stat-label">Rotasi Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">◷</div>
        <div>
            <div class="stat-num blue"><?= $totalSelesai ?></div>
            <div class="stat-label">Rotasi Selesai</div>
        </div>
    </div>
</div>

<!-- RECENT ROTATIONS -->
<div class="card">
    <div class="card-toolbar">
        <span class="card-title">Semua Jadwal Rotasi</span>
        <a href="rotasi_list.php" class="btn btn-ghost btn-sm">Lihat Semua →</a>
    </div>
    <?php if ($recentRotasi->num_rows === 0): ?>
        <div class="empty-state">
            <span class="eicon">⇄</span>
            <h3>Belum ada rotasi</h3>
            <p>Tambahkan jadwal rotasi pertama untuk mulai.</p>
        </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Staff</th>
                <th>Dari</th>
                <th>Rotasi Ke</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($r = $recentRotasi->fetch_assoc()): ?>
            <tr>
                <td>
                    <div class="name-cell">
                        <div class="avatar"><?= strtoupper(mb_substr($r['nama'], 0, 2)) ?></div>
                        <div>
                            <div class="td-name"><?= htmlspecialchars($r['nama']) ?></div>
                            <div style="font-size:.75rem;color:var(--text-mute)"><?= htmlspecialchars($r['posisi_asal']) ?></div>
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-dept"><?= htmlspecialchars($r['dept_asal']) ?></span></td>
                <td>
                    <div style="font-weight:600;color:var(--text)"><?= htmlspecialchars($r['departemen_tujuan']) ?></div>
                    <div style="font-size:.75rem;color:var(--text-mute)"><?= htmlspecialchars($r['posisi_tujuan']) ?></div>
                </td>
                <td style="font-size:.78rem;">
                    <?= date('d M Y', strtotime($r['tanggal_mulai'])) ?><br>
                    <span style="color:var(--text-mute)">s/d <?= date('d M Y', strtotime($r['tanggal_selesai'])) ?></span>
                </td>
                <td>
                    <span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span>
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="rotasi_edit.php?id=<?= $r['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                        <?php if ($r['status'] === 'aktif'): ?>
                        <a href="../index.php?selesai=<?= $r['id'] ?>" class="btn btn-complete btn-sm"
                           onclick="return confirm('Tandai rotasi ini sebagai selesai?')">✓</a>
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

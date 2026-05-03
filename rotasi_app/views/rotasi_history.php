<?php
include_once "../controllers/StaffController.php";
$ctrl    = new StaffController();
$history = $ctrl->rotasi->getAll(); // show all, sorted newest first

$pageTitle = "Riwayat Rotasi";
include_once "_header.php";
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Riwayat</div>
        <h1>Riwayat Rotasi</h1>
        <p>Seluruh rekam jejak pergerakan rotasi staff.</p>
    </div>
</div>

<div class="card">
    <div class="card-toolbar">
        <span class="card-title">Log Rotasi — Semua Status</span>
    </div>

    <?php if ($history->num_rows === 0): ?>
        <div class="empty-state">
            <span class="eicon">◷</span>
            <h3>Belum ada riwayat rotasi</h3>
            <p>Riwayat akan muncul setelah rotasi pertama dibuat.</p>
        </div>
    <?php else: ?>
    <div class="timeline">
    <?php while ($r = $history->fetch_assoc()): ?>
        <div class="tl-item">
            <div class="tl-dot <?= $r['status'] ?>"></div>
            <div class="tl-body">
                <div class="tl-name"><?= htmlspecialchars($r['nama']) ?></div>
                <div class="tl-meta">
                    <span class="badge badge-dept" style="font-size:.68rem"><?= htmlspecialchars($r['dept_asal']) ?></span>
                    &nbsp;→&nbsp;
                    <strong style="color:var(--text-soft)"><?= htmlspecialchars($r['departemen_tujuan']) ?></strong>
                    &nbsp;·&nbsp; <?= htmlspecialchars($r['posisi_tujuan']) ?>
                    <?php if (!empty($r['keterangan'])): ?>
                        &nbsp;·&nbsp; <em style="color:var(--text-mute)"><?= htmlspecialchars($r['keterangan']) ?></em>
                    <?php endif; ?>
                </div>
            </div>
            <div class="tl-right">
                <div><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></div>
                <div style="margin-top:6px"><?= date('d M Y', strtotime($r['tanggal_mulai'])) ?></div>
                <div style="color:var(--text-mute)">s/d <?= date('d M Y', strtotime($r['tanggal_selesai'])) ?></div>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include_once "_footer.php"; ?>

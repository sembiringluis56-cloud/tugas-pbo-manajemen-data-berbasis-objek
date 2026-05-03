<?php
include_once "../controllers/StaffController.php";
$ctrl   = new StaffController();
$errors = [];
$staffList = $ctrl->staff->getAll();

if (isset($_POST['simpan'])) {
    $staff_id           = (int) ($_POST['staff_id'] ?? 0);
    $departemen_tujuan  = trim($_POST['departemen_tujuan'] ?? '');
    $posisi_tujuan      = trim($_POST['posisi_tujuan'] ?? '');
    $tanggal_mulai      = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai    = trim($_POST['tanggal_selesai'] ?? '');
    $keterangan         = trim($_POST['keterangan'] ?? '');

    if ($staff_id <= 0)              $errors[] = "Pilih staff terlebih dahulu.";
    if ($departemen_tujuan === '')   $errors[] = "Departemen tujuan tidak boleh kosong.";
    if ($posisi_tujuan === '')       $errors[] = "Posisi tujuan tidak boleh kosong.";
    if ($tanggal_mulai === '')       $errors[] = "Tanggal mulai wajib diisi.";
    if ($tanggal_selesai === '')     $errors[] = "Tanggal selesai wajib diisi.";
    if ($tanggal_mulai && $tanggal_selesai && $tanggal_selesai < $tanggal_mulai)
        $errors[] = "Tanggal selesai tidak boleh sebelum tanggal mulai.";

    if (empty($errors)) {
        $ctrl->rotasi->create($staff_id, $departemen_tujuan, $posisi_tujuan, $tanggal_mulai, $tanggal_selesai, $keterangan);
        header("Location: rotasi_list.php?success=Rotasi+berhasil+dibuat");
        exit;
    }
}

$pageTitle = "Buat Rotasi";
include_once "_header.php";
?>

<?php foreach ($errors as $e): ?>
    <div class="flash flash-error">⚠ <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Form Rotasi</div>
        <h1>Buat Jadwal Rotasi</h1>
        <p>Tetapkan rotasi penugasan untuk staff terpilih.</p>
    </div>
</div>

<div class="card">
    <div class="form-wrap">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group full">
                    <label for="staff_id">Pilih Staff</label>
                    <select id="staff_id" name="staff_id" class="form-control">
                        <option value="">-- Pilih Staff --</option>
                        <?php
                        // Re-fetch if already iterated
                        $staffList = $ctrl->staff->getAll();
                        while ($s = $staffList->fetch_assoc()):
                            $sel = (isset($_POST['staff_id']) && $_POST['staff_id'] == $s['id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $s['id'] ?>" <?= $sel ?>>
                                <?= htmlspecialchars($s['nama']) ?> — <?= htmlspecialchars($s['departemen']) ?> (<?= htmlspecialchars($s['posisi']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="departemen_tujuan">Departemen Tujuan</label>
                    <input type="text" id="departemen_tujuan" name="departemen_tujuan" class="form-control"
                           placeholder="Contoh: Operasional"
                           value="<?= htmlspecialchars($_POST['departemen_tujuan'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="posisi_tujuan">Posisi Tujuan</label>
                    <input type="text" id="posisi_tujuan" name="posisi_tujuan" class="form-control"
                           placeholder="Contoh: Koordinator Lapangan"
                           value="<?= htmlspecialchars($_POST['posisi_tujuan'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control"
                           value="<?= htmlspecialchars($_POST['tanggal_mulai'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control"
                           value="<?= htmlspecialchars($_POST['tanggal_selesai'] ?? '') ?>">
                </div>
                <div class="form-group full">
                    <label for="keterangan">Keterangan (opsional)</label>
                    <textarea id="keterangan" name="keterangan" class="form-control"
                              placeholder="Catatan tambahan mengenai rotasi ini..."><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="simpan" class="btn btn-gold">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Rotasi
                </button>
                <a href="rotasi_list.php" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include_once "_footer.php"; ?>

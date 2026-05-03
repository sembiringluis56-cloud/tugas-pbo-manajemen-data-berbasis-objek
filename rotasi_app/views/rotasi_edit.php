<?php
include_once "../controllers/StaffController.php";
$ctrl = new StaffController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) { header("Location: rotasi_list.php"); exit; }

$result = $ctrl->rotasi->getById($id);
if ($result->num_rows === 0) { header("Location: rotasi_list.php"); exit; }
$row = $result->fetch_assoc();

$errors = [];

if (isset($_POST['update'])) {
    $staff_id          = (int) ($_POST['staff_id'] ?? 0);
    $departemen_tujuan = trim($_POST['departemen_tujuan'] ?? '');
    $posisi_tujuan     = trim($_POST['posisi_tujuan'] ?? '');
    $tanggal_mulai     = trim($_POST['tanggal_mulai'] ?? '');
    $tanggal_selesai   = trim($_POST['tanggal_selesai'] ?? '');
    $keterangan        = trim($_POST['keterangan'] ?? '');
    $status            = $_POST['status'] ?? 'aktif';

    if ($staff_id <= 0)            $errors[] = "Pilih staff.";
    if ($departemen_tujuan === '') $errors[] = "Departemen tujuan wajib diisi.";
    if ($posisi_tujuan === '')     $errors[] = "Posisi tujuan wajib diisi.";
    if ($tanggal_mulai === '')     $errors[] = "Tanggal mulai wajib diisi.";
    if ($tanggal_selesai === '')   $errors[] = "Tanggal selesai wajib diisi.";

    if (empty($errors)) {
        $ctrl->rotasi->update($id, $staff_id, $departemen_tujuan, $posisi_tujuan, $tanggal_mulai, $tanggal_selesai, $keterangan, $status);
        header("Location: rotasi_list.php?success=Rotasi+berhasil+diperbarui");
        exit;
    }
    $row = array_merge($row, compact('staff_id','departemen_tujuan','posisi_tujuan','tanggal_mulai','tanggal_selesai','keterangan','status'));
}

$pageTitle = "Edit Rotasi";
include_once "_header.php";
?>

<?php foreach ($errors as $e): ?>
    <div class="flash flash-error">⚠ <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Edit Rotasi</div>
        <h1>Perbarui Rotasi</h1>
        <p>Ubah detail penugasan rotasi yang sudah ada.</p>
    </div>
</div>

<div class="card">
    <div class="form-wrap">
        <form method="POST" action="rotasi_edit.php?id=<?= $id ?>">
            <div class="form-grid">
                <div class="form-group full">
                    <label>Staff</label>
                    <select name="staff_id" class="form-control">
                        <?php $staffList = $ctrl->staff->getAll(); while ($s = $staffList->fetch_assoc()): ?>
                            <option value="<?= $s['id'] ?>" <?= ($s['id'] == $row['staff_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['nama']) ?> — <?= htmlspecialchars($s['departemen']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Departemen Tujuan</label>
                    <input type="text" name="departemen_tujuan" class="form-control"
                           value="<?= htmlspecialchars($row['departemen_tujuan']) ?>">
                </div>
                <div class="form-group">
                    <label>Posisi Tujuan</label>
                    <input type="text" name="posisi_tujuan" class="form-control"
                           value="<?= htmlspecialchars($row['posisi_tujuan']) ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="<?= htmlspecialchars($row['tanggal_mulai']) ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control"
                           value="<?= htmlspecialchars($row['tanggal_selesai']) ?>">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <?php foreach (['aktif','selesai','dijadwalkan'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($row['status'] === $s) ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group full">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"><?= htmlspecialchars($row['keterangan'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="update" class="btn btn-gold">Simpan Perubahan</button>
                <a href="rotasi_list.php" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include_once "_footer.php"; ?>

<?php
include_once "../controllers/StaffController.php";
$ctrl   = new StaffController();
$errors = [];

if (isset($_POST['simpan'])) {
    $nama      = trim($_POST['nama'] ?? '');
    $departemen = trim($_POST['departemen'] ?? '');
    $posisi    = trim($_POST['posisi'] ?? '');

    if ($nama === '')       $errors[] = "Nama tidak boleh kosong.";
    if ($departemen === '') $errors[] = "Departemen tidak boleh kosong.";
    if ($posisi === '')     $errors[] = "Posisi tidak boleh kosong.";

    if (empty($errors)) {
        $ctrl->staff->create($nama, $departemen, $posisi);
        header("Location: staff_list.php?success=Staff+berhasil+ditambahkan");
        exit;
    }
}

$pageTitle = "Tambah Staff";
include_once "_header.php";
?>

<?php foreach ($errors as $e): ?>
    <div class="flash flash-error">⚠ <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Form Baru</div>
        <h1>Tambah Staff</h1>
        <p>Daftarkan pegawai baru ke dalam sistem.</p>
    </div>
</div>

<div class="card">
    <div class="form-wrap">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group full">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           placeholder="Contoh: Budi Santoso"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" autofocus>
                </div>
                <div class="form-group">
                    <label for="departemen">Departemen</label>
                    <input type="text" id="departemen" name="departemen" class="form-control"
                           placeholder="Contoh: Keuangan"
                           value="<?= htmlspecialchars($_POST['departemen'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="posisi">Posisi / Jabatan</label>
                    <input type="text" id="posisi" name="posisi" class="form-control"
                           placeholder="Contoh: Staf Administrasi"
                           value="<?= htmlspecialchars($_POST['posisi'] ?? '') ?>">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="simpan" class="btn btn-gold">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Data
                </button>
                <a href="staff_list.php" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include_once "_footer.php"; ?>

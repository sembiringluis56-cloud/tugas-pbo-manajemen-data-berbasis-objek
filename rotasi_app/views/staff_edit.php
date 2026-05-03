<?php
include_once "../controllers/StaffController.php";
$ctrl = new StaffController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) { header("Location: staff_list.php"); exit; }

$result = $ctrl->staff->getById($id);
if ($result->num_rows === 0) { header("Location: staff_list.php"); exit; }
$row = $result->fetch_assoc();

$errors = [];

if (isset($_POST['update'])) {
    $nama       = trim($_POST['nama'] ?? '');
    $departemen = trim($_POST['departemen'] ?? '');
    $posisi     = trim($_POST['posisi'] ?? '');

    if ($nama === '')       $errors[] = "Nama tidak boleh kosong.";
    if ($departemen === '') $errors[] = "Departemen tidak boleh kosong.";
    if ($posisi === '')     $errors[] = "Posisi tidak boleh kosong.";

    if (empty($errors)) {
        $ctrl->staff->update($id, $nama, $departemen, $posisi);
        header("Location: staff_list.php?success=Data+staff+berhasil+diperbarui");
        exit;
    }
    $row = ['nama' => $nama, 'departemen' => $departemen, 'posisi' => $posisi];
}

$pageTitle = "Edit Staff";
include_once "_header.php";
?>

<?php foreach ($errors as $e): ?>
    <div class="flash flash-error">⚠ <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="eyebrow">Edit Data</div>
        <h1>Edit Staff</h1>
        <p>Perbarui informasi pegawai yang sudah terdaftar.</p>
    </div>
</div>

<div class="card">
    <div class="form-wrap">
        <form method="POST" action="staff_edit.php?id=<?= $id ?>">
            <div class="form-grid">
                <div class="form-group full">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           value="<?= htmlspecialchars($row['nama']) ?>" autofocus>
                </div>
                <div class="form-group">
                    <label for="departemen">Departemen</label>
                    <input type="text" id="departemen" name="departemen" class="form-control"
                           value="<?= htmlspecialchars($row['departemen']) ?>">
                </div>
                <div class="form-group">
                    <label for="posisi">Posisi / Jabatan</label>
                    <input type="text" id="posisi" name="posisi" class="form-control"
                           value="<?= htmlspecialchars($row['posisi']) ?>">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="update" class="btn btn-gold">Simpan Perubahan</button>
                <a href="staff_list.php" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include_once "_footer.php"; ?>

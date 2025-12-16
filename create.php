<?php
session_start();
require_once "koneksi.php";
require_once "services/PesertaService.php";

// ================= PROTEKSI LOGIN =================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ================= INISIALISASI =================
$errors = [];
$data = [
    'nama' => '',
    'sekolah' => '',
    'jurusan' => '',
    'no_hp' => '',
    'alamat' => ''
];

// ================= HANDLE SUBMIT =================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Ambil input
    $data['nama']    = trim($_POST['nama'] ?? '');
    $data['sekolah'] = trim($_POST['sekolah'] ?? '');
    $data['jurusan'] = trim($_POST['jurusan'] ?? '');
    $data['no_hp']   = trim($_POST['no_hp'] ?? '');
    $data['alamat'] = trim($_POST['alamat'] ?? '');

    // ================= UPLOAD FOTO =================
    $fotoNama = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $dir = "uploads/";
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $fotoNama = time() . "_" . preg_replace(
            "/[^a-zA-Z0-9.]/",
            "_",
            $_FILES['foto']['name']
        );

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $dir . $fotoNama
        );
    }

    // ================= PANGGIL SERVICE =================
    $service = new PesertaService($kon);
    $result = $service->create($data, $fotoNama);

    if ($result['status'] === 'success') {
        header("Location: index.php");
        exit;
    }

    // Ambil error untuk ditampilkan
    $errors = $result['errors'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peserta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-3">

    <h3>Tambah Peserta</h3>

    <form method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>">
            <small class="text-danger"><?= $errors['nama'] ?? '' ?></small>
        </div>

        <div class="form-group">
            <label>Sekolah</label>
            <input type="text" name="sekolah" class="form-control" value="<?= htmlspecialchars($data['sekolah']) ?>">
            <small class="text-danger"><?= $errors['sekolah'] ?? '' ?></small>
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <select name="jurusan" class="form-control">
                <option value="">-- Pilih Jurusan --</option>
                <option value="IPA" <?= $data['jurusan'] === 'IPA' ? 'selected' : '' ?>>IPA</option>
                <option value="IPS" <?= $data['jurusan'] === 'IPS' ? 'selected' : '' ?>>IPS</option>
            </select>
            <small class="text-danger"><?= $errors['jurusan'] ?? '' ?></small>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']) ?>">
            <small class="text-danger"><?= $errors['no_hp'] ?? '' ?></small>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= htmlspecialchars($data['alamat']) ?></textarea>
            <small class="text-danger"><?= $errors['alamat'] ?? '' ?></small>
        </div>

        <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
            <small class="text-danger"><?= $errors['foto'] ?? '' ?></small>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>

</div>
</body>
</html>

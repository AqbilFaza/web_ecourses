<!DOCTYPE html>
<html>
<head>
    <title>Update</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
</head>
<body>
<div class="container">
    <?php
    include "koneksi.php";

    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if (isset($_GET['id_peserta'])) {
        $id_peserta = input($_GET["id_peserta"]);
        $sql = "SELECT * FROM peserta WHERE id_peserta=$id_peserta";
        $hasil = mysqli_query($kon, $sql);
        $data = mysqli_fetch_assoc($hasil);
    }

    // Variabel error
    $error_nama = $error_sekolah = $error_jurusan = $error_no_hp = $error_alamat = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_peserta = htmlspecialchars($_POST["id_peserta"]);
        $nama = input($_POST["nama"]);
        $sekolah = input($_POST["sekolah"]);
        $jurusan = input($_POST["jurusan"]);
        $no_hp = input($_POST["no_hp"]);
        $alamat = input($_POST["alamat"]);

        $valid = true;

        // Validasi server-side
        if (empty($nama)) { $error_nama = "Wajib diisi"; $valid = false; }
        if (empty($sekolah)) { $error_sekolah = "Wajib diisi"; $valid = false; }
        if (empty($jurusan)) { $error_jurusan = "Wajib diisi"; $valid = false; }
        if (empty($alamat)) { $error_alamat = "Wajib diisi"; $valid = false; }

        if (empty($no_hp)) {
            $error_no_hp = "No HP wajib diisi";
            $valid = false;
        } elseif (!preg_match("/^[0-9]+$/", $no_hp)) {
            $error_no_hp = "No HP hanya boleh angka";
            $valid = false;
        } elseif (strlen($no_hp) < 10) {
            $error_no_hp = "Minimal 10 digit";
            $valid = false;
        } elseif (strlen($no_hp) > 13) {
            $error_no_hp = "Maksimal 13 digit";
            $valid = false;
        }

        // Upload foto
        $foto = $data['foto'];
        if (!empty($_FILES["foto"]["name"])) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $foto_baru = time() . "_" . basename($_FILES["foto"]["name"]);
            $target_file = $target_dir . $foto_baru;
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                if (!empty($data['foto']) && file_exists("uploads/" . $data['foto'])) {
                    unlink("uploads/" . $data['foto']);
                }
                $foto = $foto_baru;
            }
        }

        if ($valid) {
            $sql = "UPDATE peserta SET 
                    nama='$nama',
                    sekolah='$sekolah',
                    jurusan='$jurusan',
                    no_hp='$no_hp',
                    alamat='$alamat',
                    foto='$foto'
                    WHERE id_peserta=$id_peserta";

            $hasil = mysqli_query($kon, $sql);

            if ($hasil) {
                header("Location:index.php");
                exit;
            } else {
                echo "<div class='alert alert-danger'> Data Gagal disimpan.</div>";
            }
        }
    }
    ?>

    <h2>Update Data</h2>

    <form id="formUpdate" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" enctype="multipart/form-data" novalidate>
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukan Nama" value="<?php echo isset($data['nama']) ? $data['nama'] : ''; ?>">
            <small id="error_nama" class="text-danger"><?php echo $error_nama; ?></small>
        </div>

        <div class="form-group">
            <label>Sekolah:</label>
            <input type="text" id="sekolah" name="sekolah" class="form-control" placeholder="Masukan Nama Sekolah" value="<?php echo isset($data['sekolah']) ? $data['sekolah'] : ''; ?>">
            <small id="error_sekolah" class="text-danger"><?php echo $error_sekolah; ?></small>
        </div>

        <div class="form-group">
            <label>Jurusan :</label>
            <select id="jurusan" name="jurusan" class="form-control">
                <option value="">-- Pilih Jurusan --</option>
                <option value="IPA" <?php if(isset($data['jurusan']) && $data['jurusan']=="IPA") echo "selected"; ?>>Ilmu Pengetahuan Alam</option>
                <option value="IPS" <?php if(isset($data['jurusan']) && $data['jurusan']=="IPS") echo "selected"; ?>>Ilmu Pengetahuan Sosial</option>
            </select>
            <small id="error_jurusan" class="text-danger"><?php echo $error_jurusan; ?></small>
        </div>

        <div class="form-group">
            <label>No HP:</label>
            <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="Masukan No HP" value="<?php echo isset($data['no_hp']) ? $data['no_hp'] : ''; ?>">
            <small id="error_no_hp" class="text-danger"><?php echo $error_no_hp; ?></small>
        </div>

        <div class="form-group">
            <label>Alamat:</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="5" placeholder="Masukan Alamat"><?php echo isset($data['alamat']) ? $data['alamat'] : ''; ?></textarea>
            <small id="error_alamat" class="text-danger"><?php echo $error_alamat; ?></small>
        </div>

        <div class="form-group">
            <label>Upload Foto Baru (kosongkan jika tidak diganti):</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
            <small id="error_foto" class="text-danger"></small>
        </div>

        <?php if (!empty($data["foto"])): ?>
            <p>Foto lama:</p>
            <img src="uploads/<?php echo $data["foto"]; ?>" width="100" height="70" class="mb-3">
        <?php endif; ?>

        <input type="hidden" name="id_peserta" value="<?php echo $data['id_peserta']; ?>">

        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<!--  JavaScript Validasi Real-Time -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("formUpdate");

    const fields = [
        { id: "nama", errorId: "error_nama", label: "Wajib diisi" },
        { id: "sekolah", errorId: "error_sekolah", label: "Wajib diisi" },
        { id: "jurusan", errorId: "error_jurusan", label: "Wajib diisi" },
        { id: "alamat", errorId: "error_alamat", label: "Wajib diisi" }
    ];

    const noHpInput = document.getElementById("no_hp");
    const errorNoHp = document.getElementById("error_no_hp");

    function validateRequired(id, errorId, label) {
        const input = document.getElementById(id);
        const error = document.getElementById(errorId);
        const value = input.value.trim();
        if (value === "") {
            error.textContent = label;
            return false;
        } else {
            error.textContent = "";
            return true;
        }
    }

    function validateNoHp() {
        const value = noHpInput.value.trim();
        let message = "";
        if (value === "") {
            message = "No HP wajib diisi";
        } else if (!/^[0-9]+$/.test(value)) {
            message = "No HP hanya boleh angka";
        } else if (value.length < 10) {
            message = "Minimal 10 digit";
        } else if (value.length > 13) {
            message = "Maksimal 13 digit";
        }
        errorNoHp.textContent = message;
        return message === "";
    }

    // Real-time event listener
    noHpInput.addEventListener("input", validateNoHp);
    fields.forEach(f => {
        const input = document.getElementById(f.id);
        input.addEventListener("input", () => validateRequired(f.id, f.errorId, f.label));
        if (f.id === "jurusan") input.addEventListener("change", () => validateRequired(f.id, f.errorId, f.label));
    });

    // Cegah submit jika masih ada error
    form.addEventListener("submit", function(e) {
        let valid = true;
        fields.forEach(f => { if (!validateRequired(f.id, f.errorId, f.label)) valid = false; });
        if (!validateNoHp()) valid = false;
        if (!valid) e.preventDefault();
    });
});
</script>

</body>
</html>

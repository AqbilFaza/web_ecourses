<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <title>Ecourses</title>
    <style>
        .navbar-custom {
            background: linear-gradient(135deg, #e91e63, #9c27b0);
        }
        .btn-tambah {
            background-color: #9c27b0;
            color: #fff;
        }
        .btn-tambah:hover {
            background-color: #7b1fa2;
            color: #fff;
        }
        .table thead {
            background-color: #e91e63;
            color: #fff;
        }
        .table tbody tr {
            background-color: #ffffffff;
            color: #000000ff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <span class="navbar-brand mb-0 h1">ECOURSES</span>
        <div class="ml-auto">
            <a href="logout.php" class="btn btn-light btn-sm">Keluar</a>
        </div>
    </nav>

<div class="container">
    <br>
    <h4 class="text-center">DAFTAR PESERTA KURSUS</h4>
<?php
    include "koneksi.php";

    if (isset($_GET['id_peserta'])) {
        $id_peserta=htmlspecialchars($_GET["id_peserta"]);

        $sql="delete from peserta where id_peserta='$id_peserta' ";
        $hasil=mysqli_query($kon,$sql);

        if ($hasil) {
            header("Location:index.php");
        } else {
            echo "<div class='alert alert-danger'> Data Gagal dihapus.</div>";
        }
    }
?>

<table class="my-3 table table-bordered">
    <thead>
        <tr>           
            <th>No</th>
            <th>Nama</th>
            <th>Sekolah</th>
            <th>Jurusan</th>
            <th>No Hp</th>
            <th>Alamat</th>
            <th>Foto Kartu Identitas</th>
            <th colspan='2'>Aksi</th>
        </tr>
    </thead>

    <?php
    $sql="select * from peserta order by id_peserta asc";
    $hasil=mysqli_query($kon,$sql);
    $no=0;
    while ($data = mysqli_fetch_array($hasil)) {
        $no++;
    ?>
    <tbody>
        <tr>
            <td><?php echo $no;?></td>
            <td><?php echo $data["nama"]; ?></td>
            <td><?php echo $data["sekolah"]; ?></td>
            <td><?php echo $data["jurusan"]; ?></td>
            <td><?php echo $data["no_hp"]; ?></td>
            <td><?php echo $data["alamat"]; ?></td>
            <td>
                <?php if (!empty($data["foto"])): ?>
                    <img src="uploads/<?php echo $data["foto"]; ?>" width="80" height="50">
                <?php else: ?>
                    <span class="text-muted">Belum ada foto</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="update.php?id_peserta=<?php echo htmlspecialchars($data['id_peserta']); ?>" class="btn btn-warning btn-sm" role="button">Update</a>
                <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?id_peserta=<?php echo $data['id_peserta']; ?>" class="btn btn-danger btn-sm" role="button">Delete</a>
            </td>
        </tr>
    </tbody>
    <?php
    }
    ?>
</table>
<a href="create.php" class="btn btn-tambah" role="button">Tambah Data</a>
</div>
</body>
</html>

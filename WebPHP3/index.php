<?php
include "koneksi.php";

session_start();

if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
    crossorigin="anonymous">
    <link rel="stylesheet" href="styless.css">
    <title>Dashboard</title>
</head>
<body>
    <section id="navbar">
        <nav class="navbar navbar-expand-lg bg-dark fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand text-white" href="#">SaikenoAD</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="logout.php"><button type="button" class="btn btn-dark">Logout</button></a>
        </li>
      </ul>
    </div>
  </div>
</nav>
        </section>
    <section id="data">
        <div class="container-content">
        <div class="row mb-3">
          <div class="col-md-6">
    <h2 class="text-white text-start">Data Mahasiswa</h2>
    </div>
          <div class="col-md-6 ms-auto" data-bs-theme="dark">
            <form class="d-flex flex-column flex-md-row mb-3" role="search">
      <input class="form-control me-md-2 mb-2 mb-md-0" type="search" placeholder="Cari Nama" aria-label="Search" name="cari" value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>" />
      <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </form>
    </div>
    </div>
            </div>
            <div class="row mb-3 padd">
                <div class="col">
    <div class="table-responsive-custom">
    <table class="table table-bordered table-dark">
        <tr class="table-success">
            <th scope="col">No</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>
        <?php
        if (isset($_GET['cari'])) {
            $cari = $_GET['cari'];
            $sql = "SELECT * FROM mahasiswa WHERE nama LIKE '%$cari%'";
        } else {
            $sql = "SELECT * FROM mahasiswa";
        }
        $query = mysqli_query($koneksi, $sql);
        $no = 1;
        while ($data = mysqli_fetch_array($query)) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $data['nama'] ?></td>
        <td><?= $data['npm'] ?></td>
        <td><?= $data['nilai'] ?></td>
        <td style="width: 20%;">
            <a href="edit_data.php?id=<?= $data['id'] ?>"><button type="button" class="btn btn-warning">Edit</button></a>
            <a href="proses_hapus_data.php?id=<?= $data['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><button type="button" class="btn btn-danger">Hapus</button></a>
        </td>
    </tr>
<?php
}
?>
    </table>
    </div>
    </div>
    <br>
    <a href="tambah_data.php"><button type="button" class="btn btn-primary">Tambah Data</button></a>
        </div>
    </section>
    <footer class="text-white text-center p-2 bg-dark mt-5 fixed-bottom">
      <p class="text-white">
        Created By
        <a href="https://github.com/Bagasyogta" class="text-white fw-bold"
          >Saikeno</a
        >
      </p>
    </footer>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>
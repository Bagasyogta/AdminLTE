<?php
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
    <title>Tambah Data</title>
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
        <section id="tambah">
    <div class="container-content">
    <h2 class="text-white text-start">Tambah Data Mahasiswa</h2>
    <form action="proses_tambah_data.php" method="POST" class="needs-validation">
        <table>
            <tr>
            <div class="row mb-3" data-bs-theme="dark">
            <label for="nama" class="col-sm-2 col-form-label col-form-label-sm text-white">Nama</label>
            <div class="col-sm-10">
                <input type="text" class="form-control form-control-sm" id="nama" placeholder="Nama" name="nama" required>
            </div>
</div>
            </tr>
            <tr>
                <div class="row mb-3" data-bs-theme="dark">
                    <label for="npm" class="col-sm-2 col-form-label col-form-label-sm text-white">NPM</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control form-control-sm" id="npm" placeholder="NPM" name="npm" required>
                    </div>
                </div>
            </tr>
            <tr>
                <div class="row mb-3" data-bs-theme="dark">
                    <label for="nilai" class="col-sm-2 col-form-label col-form-label-sm text-white">Nilai</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control form-control-sm" id="nilai" placeholder="Nilai" name="nilai" required>
                    </div>
                </div>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" class="btn btn-primary">Tambah Data</button>
                <a href="index.php"><button type="button" class="btn btn-outline-primary">Kembali</button></a></td>
            </tr>
        </table>
    </form>
    </div>
</section>
<footer class="text-white text-center p-2 bg-dark mt-5 fixed-bottom">
      <p class="text-dark"><footer class="text-white text-center p-2 bg-dark mt-5 fixed-bottom">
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
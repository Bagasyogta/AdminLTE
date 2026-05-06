<?php
date_default_timezone_set("Asia/Jakarta");
include 'koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = strtolower(trim($_POST['username'] ?? ''));
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } else {
        // cek apakah email sudah ada
        $sql_check_email = "SELECT * FROM user WHERE email='$email'";
        $result_email = mysqli_query($koneksi, $sql_check_email);

        // cek apakah username sudah ada
        $sql_check_username = "SELECT * FROM user WHERE username='$username'";
        $result_username = mysqli_query($koneksi, $sql_check_username);

        if (mysqli_num_rows($result_email) > 0) {
            $error = 'Email sudah terdaftar!';
        } elseif (mysqli_num_rows($result_username) > 0) {
            $error = 'Username sudah dipakai!';
        } else {
            // insert user baru
            $sql_insert = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password')";
            if (mysqli_query($koneksi, $sql_insert)) {
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Terjadi kesalahan saat registrasi.';
            }
        }
    }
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
    <title>Register</title>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center">
<div class="card border-light text-bg-dark mb-3 shadow-sm ">
  <div class="card-header">REGISTER</div>
  <div class="card-body">
        <form action="register.php" method="POST" class="needs-validation">
        <table>
            <tr>
                <div class="row mb-3" data-bs-theme="dark">
                    <label for="email" class="col-sm-2 col-form-label col-form-label-sm text-white">Username</label>
                    <div class="col-sm-10">
                        <input type="username" class="form-control form-control-sm" id="username" placeholder="Username" name= "username" required>
                    </div>
                </div>
            </tr>
            <tr>
            <div class="row mb-3" data-bs-theme="dark">
            <label for="email" class="col-sm-2 col-form-label col-form-label-sm text-white">Email</label>
            <div class="col-sm-10">
                <input type="email" class="form-control form-control-sm" id="email" placeholder="Email" name="email" required>
    </div>
            </div>
</div>
            </tr>
            <tr>
                <div class="row mb-3" data-bs-theme="dark">
                    <label for="email" class="col-sm-2 col-form-label col-form-label-sm text-white">Password</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control form-control-sm" id="password" placeholder="Password" name="password" required>
                    </div>
                </div>
            </tr>
            <tr>
                <td><button type="submit" class="btn btn-primary">Submit</button>
                <a href="login.php"><button type="button" class="btn btn-outline-primary">Login</button></a></td>
            </tr>
        </table>
    </form>
  </div>
</div>
</div>
<?php if (!empty($error)) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>
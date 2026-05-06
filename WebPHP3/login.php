<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

include 'koneksi.php';

if (isset($_SESSION['user_login'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = strtolower(trim($_POST['password'] ?? ''));

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi!';
    } else {

         $sql    = "SELECT * FROM user WHERE email='$email' AND password='$password'";
        $result = mysqli_query($koneksi, $sql);
        $user   = mysqli_fetch_assoc($result) ;

        if ($user) {
            $_SESSION['user_login'] = $user['username'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['login_time'] = date('d-m-Y H:i:s');

            header("Location: index.php");
            exit();
        } else {
            $error = 'Email atau password salah!';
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
    <title>Login</title>
</head>
<body>
     <div class="container d-flex justify-content-center align-items-center">
<div class="card border-light text-bg-dark mb-3 shadow-sm ">
  <div class="card-header">LOGIN</div>
  <div class="card-body">
        <form action="login.php" method="POST" class="needs-validation">
        <table>
            <tr>
            <div class="row mb-3" data-bs-theme="dark">
            <label for="email" class="col-sm-2 col-form-label col-form-label-sm text-white">Email</label>
            <div class="col-sm-10">
                <input type="email" class="form-control form-control-sm" id="email" placeholder="Email" name="email" required>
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
                <td class="padbut"><button type="submit" class="btn btn-primary">Submit</button>
                <a href="register.php"><button type="button" class="btn btn-outline-primary">Register</button></a></td>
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
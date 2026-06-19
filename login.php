<?php
session_start();
include 'config/koneksi.php';

if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if($cek > 0){
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    }else{
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login SPK Magang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<div class="login-page">

    <div class="login-wrapper">
        <div class="row g-0">

            <div class="col-md-6 login-left">
                <div class="login-logo">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>

                <h1 class="login-title">
                    SPK Tempat Magang Terbaik
                </h1>

                <p class="login-subtitle">
                    Sistem Pendukung Keputusan untuk membantu mahasiswa Informatika
                    memilih tempat magang terbaik menggunakan metode SAW.
                </p>

                <div class="login-illustration">
                    🎓🏢📊
                </div>
            </div>

            <div class="col-md-6 login-right">

                <h3 class="login-form-title mb-2">
                    Selamat Datang
                </h3>

                <p class="text-muted mb-4">
                    Silakan login sebagai admin untuk masuk ke dashboard sistem.
                </p>

                <?php if(isset($error)){ ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <?= $error; ?>
                    </div>
                <?php } ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-person-fill text-primary"></i>
                            </span>
                            <input type="text" name="username" class="form-control login-input" placeholder="Masukkan username" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-lock-fill text-primary"></i>
                            </span>
                            <input type="password" name="password" class="form-control login-input" placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary w-100 login-btn">
                        <i class="bi bi-box-arrow-in-right"></i> Login Sekarang
                    </button>

                </form>
            </div>

        </div>
    </div>

</div>

</body>
</html>
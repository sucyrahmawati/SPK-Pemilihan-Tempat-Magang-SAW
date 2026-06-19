<?php
session_start();
include 'config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$jml_kriteria = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kriteria"));
$jml_alternatif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM alternatif"));
$jml_penilaian = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM penilaian"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SPK Magang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-custom navbar-dark shadow">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <div class="logo-box">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <span class="navbar-brand fw-bold mb-0">SPK Tempat Magang</span>
                <div class="text-white-50 small">Metode Simple Additive Weighting</div>
            </div>
        </div>

        <a href="logout.php" class="btn btn-light btn-sm px-3">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">
            <h5 class="sidebar-title">
                <i class="bi bi-grid-fill"></i> Menu Utama
            </h5>

            <a href="dashboard.php" class="menu-link active"><i class="bi bi-house-door-fill"></i> Dashboard</a>
            <a href="kriteria/index.php" class="menu-link"><i class="bi bi-list-check"></i> Data Kriteria</a>
            <a href="alternatif/index.php" class="menu-link"><i class="bi bi-building"></i> Data Alternatif</a>
            <a href="penilaian/index.php" class="menu-link"><i class="bi bi-pencil-square"></i> Nilai Alternatif</a>
            <a href="saw/matriks.php" class="menu-link"><i class="bi bi-calculator"></i> Proses Perhitungan Metode SAW</a>
            <a href="saw/ranking.php" class="menu-link"><i class="bi bi-bar-chart-fill"></i> Hasil Akhir / Ranking</a>
            <a href="saw/terbaik.php" class="menu-link"><i class="bi bi-trophy-fill"></i> Alternatif Terbaik</a>
        </div>

        <div class="col-md-10 p-4">

            <div class="card hero-card fade-up mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="hero-title">Sistem Pendukung Keputusan Tempat Magang Terbaik</h2>
                            <p class="text-muted">
                                Pemilihan Tempat Magang Terbaik bagi Mahasiswa Informatika
                                Menggunakan Metode SAW.
                            </p>
                        </div>
                        <div class="col-md-4 hero-img">
                            🎓🏢
                        </div>
                    </div>
                </div>
            </div>

            <div class="row fade-up">

                <div class="col-md-3 mb-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="icon-circle bg-blue"><i class="bi bi-list-check"></i></div>
                            <h6 class="text-muted">Jumlah Kriteria</h6>
                            <h2 class="fw-bold text-primary"><?= $jml_kriteria; ?></h2>
                            <p class="mb-0">Data kriteria SPK</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="icon-circle bg-green"><i class="bi bi-building"></i></div>
                            <h6 class="text-muted">Jumlah Alternatif</h6>
                            <h2 class="fw-bold text-success"><?= $jml_alternatif; ?></h2>
                            <p class="mb-0">Tempat magang</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="icon-circle bg-yellow"><i class="bi bi-pencil-square"></i></div>
                            <h6 class="text-muted">Jumlah Penilaian</h6>
                            <h2 class="fw-bold text-warning"><?= $jml_penilaian; ?></h2>
                            <p class="mb-0">Nilai alternatif</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="icon-circle bg-red"><i class="bi bi-calculator-fill"></i></div>
                            <h6 class="text-muted">Metode SPK</h6>
                            <h2 class="fw-bold text-danger">SAW</h2>
                            <p class="mb-0">Simple Additive Weighting</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card info-card mt-4 fade-up">
                <div class="info-header">
                    <i class="bi bi-info-circle-fill"></i> Informasi Sistem
                </div>

                <div class="card-body p-4">
                    <p>
                        Sistem ini membantu mahasiswa Informatika menentukan tempat magang terbaik
                        berdasarkan kriteria kesesuaian bidang, fasilitas teknologi, peluang karir,
                        jarak dari kampus, dan uang saku.
                    </p>

                    <div class="row mt-3">
                        <div class="col-md-4 mb-2">
                            <a href="kriteria/index.php" class="btn btn-primary w-100 btn-modern">
                                <i class="bi bi-list-check"></i> Data Kriteria
                            </a>
                        </div>

                        <div class="col-md-4 mb-2">
                            <a href="alternatif/index.php" class="btn btn-primary w-100 btn-modern">
                                <i class="bi bi-building"></i> Data Alternatif
                            </a>
                        </div>

                        <div class="col-md-4 mb-2">
                            <a href="saw/ranking.php" class="btn btn-primary w-100 btn-modern">
                                <i class="bi bi-trophy-fill"></i> Lihat Ranking
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="text-center mt-4 text-muted">
                <small>
                    Sistem Pendukung Keputusan Pemilihan Tempat Magang Terbaik © 2026
                </small>
            </footer>

        </div>
    </div>
</div>

</body>
</html>
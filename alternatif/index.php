<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Alternatif</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>

<div class="page-content">

    <div class="container">

        <div class="page-card bg-white">

            <div class="page-header">
                <h4>
                    <i class="bi bi-building-fill"></i>
                    Data Alternatif Tempat Magang
                </h4>
                <p class="mb-0">
                    Daftar tempat magang yang menjadi alternatif pada proses pengambilan keputusan.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="../dashboard.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Dashboard
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover custom-table">

                        <thead>
                            <tr align="center">
                                <th width="8%">No</th>
                                <th width="20%">Kode Alternatif</th>
                                <th>Nama Tempat Magang</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1;
                        while($row = mysqli_fetch_array($data)){
                        ?>

                            <tr>
                                <td align="center"><?= $no++; ?></td>

                                <td align="center">
                                    <span class="kode-alt">
                                        <?= $row['kode_alternatif']; ?>
                                    </span>
                                </td>

                                <td>
                                    <i class="bi bi-geo-alt-fill alternatif-icon"></i>
                                    <?= $row['nama_alternatif']; ?>
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>
                </div>

                <div class="info-box">
                    <h6>
                        <i class="bi bi-info-circle-fill"></i>
                        Informasi
                    </h6>

                    <p class="mb-0">
                        Data alternatif di atas merupakan daftar tempat magang di Sulawesi Tenggara
                        yang akan dihitung menggunakan metode <b>Simple Additive Weighting (SAW)</b>
                        berdasarkan kriteria yang telah ditentukan.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
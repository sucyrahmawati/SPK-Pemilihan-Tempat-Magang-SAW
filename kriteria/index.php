<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM kriteria");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kriteria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>

<div class="page-content">

    <div class="container">

        <div class="page-card bg-white">

            <div class="page-header">
                <h4><i class="bi bi-list-check"></i> Data Kriteria</h4>
                <p class="mb-0">Daftar kriteria, bobot, dan atribut yang digunakan dalam metode SAW.</p>
            </div>

            <div class="card-body p-4">

                <a href="../dashboard.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover custom-table">
                        <thead>
                            <tr align="center">
                                <th>No</th>
                                <th>Kode Kriteria</th>
                                <th>Nama Kriteria</th>
                                <th>Bobot</th>
                                <th>Atribut</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no=1;
                            while($row=mysqli_fetch_array($data)){
                            ?>
                            <tr>
                                <td align="center"><?= $no++; ?></td>
                                <td align="center"><b><?= $row['kode_kriteria']; ?></b></td>
                                <td><?= $row['nama_kriteria']; ?></td>
                                <td align="center"><?= $row['bobot']; ?></td>
                                <td align="center">
                                    <?php
                                    if($row['atribut']=="Benefit"){
                                        echo "<span class='badge-benefit'>Benefit</span>";
                                    }else{
                                        echo "<span class='badge-cost'>Cost</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

$alternatif = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nilai Alternatif</title>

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
                    <i class="bi bi-pencil-square"></i>
                    Nilai Alternatif
                </h4>
                <p class="mb-0">
                    Halaman ini menampilkan data nilai setiap tempat magang terhadap masing-masing kriteria.
                    Data ini menjadi input awal sebelum diproses menggunakan metode SAW.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="../dashboard.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Dashboard
                </a>

                <div class="penilaian-note mb-4">
                    <h6>
                        <i class="bi bi-info-circle-fill"></i>
                        Penjelasan Nilai Alternatif
                    </h6>
                    <p class="mb-0">
                        Nilai alternatif merupakan data penilaian awal yang diberikan pada setiap tempat magang
                        berdasarkan kriteria yang telah ditentukan, seperti kesesuaian bidang Informatika,
                        fasilitas teknologi, peluang karir, jarak dari kampus, dan uang saku.
                        Data pada halaman ini belum dihitung, melainkan masih berupa nilai asli dari database.
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover custom-table">

                        <thead>
                            <tr align="center">
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Alternatif</th>

                                <?php while($k = mysqli_fetch_array($kriteria)){ ?>
                                    <th><?= $k['kode_kriteria']; ?></th>
                                <?php } ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            while($a = mysqli_fetch_array($alternatif)){
                            ?>
                            <tr>
                                <td align="center"><?= $no++; ?></td>

                                <td align="center">
                                    <span class="kode-alt">
                                        <?= $a['kode_alternatif']; ?>
                                    </span>
                                </td>

                                <td>
                                    <i class="bi bi-building penilaian-icon"></i>
                                    <?= $a['nama_alternatif']; ?>
                                </td>

                                <?php
                                $kriteria2 = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");

                                while($k2 = mysqli_fetch_array($kriteria2)){
                                    $nilai = mysqli_query($conn, "SELECT nilai FROM penilaian 
                                        WHERE id_alternatif='$a[id_alternatif]' 
                                        AND id_kriteria='$k2[id_kriteria]'");

                                    $n = mysqli_fetch_array($nilai);
                                    $angka = $n['nilai'];

                                    if($angka >= 85){
                                        $class = "high";
                                    }elseif($angka >= 70){
                                        $class = "medium";
                                    }else{
                                        $class = "low";
                                    }
                                ?>

                                    <td align="center">
                                        <span class="nilai-badge <?= $class; ?>">
                                            <?= $angka; ?>
                                        </span>
                                    </td>

                                <?php } ?>

                            </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                </div>

                <div class="penilaian-note">
                    <h6>
                        <i class="bi bi-lightbulb-fill"></i>
                        Catatan
                    </h6>
                    <p class="mb-0">
                        Nilai pada tabel ini nantinya akan dibentuk menjadi <b>Matriks Keputusan</b>
                        pada tahap proses perhitungan metode SAW. Jadi, meskipun angka yang digunakan sama,
                        fungsi halaman ini adalah sebagai <b>data input nilai alternatif</b>,
                        sedangkan matriks keputusan adalah bentuk matematis untuk proses perhitungan.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
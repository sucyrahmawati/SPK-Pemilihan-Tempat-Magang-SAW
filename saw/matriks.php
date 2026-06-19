<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Matriks Keputusan</title>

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
                    <i class="bi bi-table"></i>
                    Proses Perhitungan Metode SPK - Matriks Keputusan
                </h4>
                <p class="mb-0">
                    Tahap pertama dalam metode SAW adalah membentuk matriks keputusan dari data nilai alternatif.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="../dashboard.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Dashboard
                </a>

                <a href="normalisasi.php" class="btn btn-next mb-3">
                    Lanjut Normalisasi
                    <i class="bi bi-arrow-right-circle"></i>
                </a>

                <div class="matriks-info">

                    <div class="rumus-box">
                        <h5>
                            <i class="bi bi-journal-text"></i>
                            Pembentukan Matriks Keputusan
                        </h5>

                        <p>
                            Matriks keputusan merupakan susunan nilai awal dari setiap alternatif
                            terhadap masing-masing kriteria. Dalam metode SAW, matriks keputusan
                            dilambangkan dengan <b>X = [x<sub>ij</sub>]</b>.
                        </p>

                        <div class="rumus-card">
                            <h6>Rumus Matriks Keputusan</h6>
                            <h3>X = [x<sub>ij</sub>]</h3>

                            <p class="mb-0">
                                <b>x<sub>ij</sub></b> = nilai alternatif ke-i terhadap kriteria ke-j.
                            </p>
                        </div>

                        <div class="proses-card mt-3">
                            <h6>Proses Pembentukan Matriks</h6>

                            <ul>
                                <li>Mengambil data alternatif tempat magang dari database.</li>
                                <li>Mengambil data kriteria penilaian C1 sampai C5.</li>
                                <li>Mengambil nilai setiap alternatif terhadap setiap kriteria.</li>
                                <li>Menyusun nilai tersebut ke dalam bentuk matriks keputusan.</li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover custom-table">

                        <thead>
                            <tr align="center">
                                <th>No</th>
                                <th>Kode</th>
                                <th>Alternatif</th>

                                <?php
                                $kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
                                while($k = mysqli_fetch_array($kriteria)){
                                    echo "<th>".$k['kode_kriteria']."</th>";
                                }
                                ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            $alternatif = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");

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
                                    <i class="bi bi-building matriks-icon"></i>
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

                <div class="hasil-matriks">
                    <h5>
                        <i class="bi bi-check-circle-fill"></i>
                        Hasil Matriks Keputusan
                    </h5>

                    <p>
                        Tabel di atas merupakan hasil pembentukan matriks keputusan <b>X</b>.
                        Nilai-nilai tersebut masih berupa nilai asli dari data penilaian alternatif
                        dan belum melalui proses normalisasi.
                    </p>

                    <div class="alert alert-light border-start border-4 border-success mb-0">
                        <b>Kesimpulan:</b><br>
                        Matriks keputusan diperoleh dari data nilai alternatif terhadap masing-masing kriteria.
                        Matriks ini menjadi dasar utama sebelum dilakukan proses normalisasi pada metode SAW.
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
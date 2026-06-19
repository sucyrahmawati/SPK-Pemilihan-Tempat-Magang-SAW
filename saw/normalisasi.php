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
    <title>Normalisasi SAW</title>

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
                    <i class="bi bi-sliders"></i>
                    Proses Perhitungan Metode SPK - Normalisasi SAW
                </h4>
                <p class="mb-0">
                    Tahap normalisasi digunakan untuk menyamakan skala nilai pada setiap kriteria.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="matriks.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Matriks
                </a>

                <a href="perhitungan.php" class="btn btn-next mb-3">
                    Lanjut Nilai Preferensi
                    <i class="bi bi-arrow-right-circle"></i>
                </a>

                <div class="normalisasi-info">

                    <div class="normalisasi-box">
                        <h5>
                            <i class="bi bi-calculator-fill"></i>
                            Rumus Normalisasi SAW
                        </h5>

                        <p>
                            Normalisasi dilakukan agar semua nilai memiliki skala yang sebanding.
                            Rumus yang digunakan berbeda antara kriteria <b>Benefit</b> dan <b>Cost</b>.
                        </p>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="formula-card">
                                    <h6>Kriteria Benefit</h6>
                                    <h3>r<sub>ij</sub> = x<sub>ij</sub> / Max(x<sub>ij</sub>)</h3>
                                    <p class="mb-0">
                                        Digunakan untuk kriteria yang semakin besar nilainya semakin baik.
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="formula-card">
                                    <h6>Kriteria Cost</h6>
                                    <h3>r<sub>ij</sub> = Min(x<sub>ij</sub>) / x<sub>ij</sub></h3>
                                    <p class="mb-0">
                                        Digunakan untuk kriteria yang semakin kecil nilainya semakin baik.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="proses-card mt-2">
                            <h6>Proses Normalisasi</h6>
                            <ul>
                                <li>Menentukan nilai maksimum pada kriteria Benefit.</li>
                                <li>Menentukan nilai minimum pada kriteria Cost.</li>
                                <li>Menghitung setiap nilai alternatif menggunakan rumus normalisasi.</li>
                                <li>Menyusun hasilnya ke dalam matriks normalisasi.</li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="table-responsive mt-4">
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
                                    $qnilai = mysqli_query($conn, "SELECT nilai FROM penilaian 
                                        WHERE id_alternatif='$a[id_alternatif]' 
                                        AND id_kriteria='$k2[id_kriteria]'");
                                    $nilai = mysqli_fetch_array($qnilai);

                                    if($k2['atribut'] == 'Benefit'){
                                        $qmax = mysqli_query($conn, "SELECT MAX(nilai) AS max_nilai FROM penilaian WHERE id_kriteria='$k2[id_kriteria]'");
                                        $max = mysqli_fetch_array($qmax);
                                        $normalisasi = $nilai['nilai'] / $max['max_nilai'];
                                    }else{
                                        $qmin = mysqli_query($conn, "SELECT MIN(nilai) AS min_nilai FROM penilaian WHERE id_kriteria='$k2[id_kriteria]'");
                                        $min = mysqli_fetch_array($qmin);
                                        $normalisasi = $min['min_nilai'] / $nilai['nilai'];
                                    }
                                ?>

                                    <td align="center">
                                        <span class="normalisasi-badge">
                                            <?= number_format($normalisasi, 3); ?>
                                        </span>
                                    </td>

                                <?php } ?>

                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="hasil-normalisasi">
                    <h5>
                        <i class="bi bi-check-circle-fill"></i>
                        Hasil Matriks Normalisasi
                    </h5>

                    <p>
                        Tabel di atas merupakan hasil normalisasi dari matriks keputusan.
                        Nilai normalisasi ini akan digunakan pada tahap berikutnya untuk menghitung
                        nilai preferensi setiap alternatif.
                    </p>

                    <div class="alert alert-light border-start border-4 border-success mb-0">
                        <b>Kesimpulan:</b><br>
                        Normalisasi membuat seluruh nilai kriteria berada pada skala yang sama,
                        sehingga dapat dikalikan dengan bobot kriteria pada proses nilai preferensi.
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
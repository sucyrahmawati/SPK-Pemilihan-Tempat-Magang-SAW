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
    <title>Nilai Preferensi SAW</title>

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
                    <i class="bi bi-calculator-fill"></i>
                    Proses Perhitungan Metode SPK - Nilai Preferensi
                </h4>
                <p class="mb-0">
                    Nilai preferensi diperoleh dari hasil perkalian bobot kriteria dengan nilai normalisasi.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="normalisasi.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Normalisasi
                </a>

                <a href="ranking.php" class="btn btn-next mb-3">
                    Lanjut Ranking
                    <i class="bi bi-arrow-right-circle"></i>
                </a>

                <div class="preferensi-info">
                    <div class="preferensi-box">
                        <h5>
                            <i class="bi bi-journal-text"></i>
                            Rumus Nilai Preferensi SAW
                        </h5>

                        <p>
                            Setelah nilai normalisasi diperoleh, langkah berikutnya adalah menghitung
                            nilai preferensi. Nilai preferensi diperoleh dengan menjumlahkan hasil
                            perkalian antara bobot kriteria dan nilai normalisasi.
                        </p>

                        <div class="preferensi-rumus">
                            <h6>Rumus</h6>
                            <h3>V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)</h3>

                            <p class="mb-0">
                                <b>V<sub>i</sub></b> = nilai akhir alternatif,
                                <b>w<sub>j</sub></b> = bobot kriteria,
                                <b>r<sub>ij</sub></b> = nilai normalisasi.
                            </p>
                        </div>

                        <div class="proses-card mt-3">
                            <h6>Proses Perhitungan</h6>
                            <ul>
                                <li>Mengambil nilai normalisasi setiap alternatif.</li>
                                <li>Mengalikan nilai normalisasi dengan bobot masing-masing kriteria.</li>
                                <li>Menjumlahkan seluruh hasil perkalian tersebut.</li>
                                <li>Hasil penjumlahan menjadi nilai preferensi setiap alternatif.</li>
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
                                <th>Nilai Preferensi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            $alternatif = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");

                            while($a = mysqli_fetch_array($alternatif)){
                                $total = 0;

                                $kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");

                                while($k = mysqli_fetch_array($kriteria)){
                                    $qnilai = mysqli_query($conn, "SELECT nilai FROM penilaian 
                                        WHERE id_alternatif='$a[id_alternatif]' 
                                        AND id_kriteria='$k[id_kriteria]'");

                                    $nilai = mysqli_fetch_array($qnilai);

                                    if($k['atribut'] == 'Benefit'){
                                        $qmax = mysqli_query($conn, "SELECT MAX(nilai) AS max_nilai 
                                            FROM penilaian 
                                            WHERE id_kriteria='$k[id_kriteria]'");

                                        $max = mysqli_fetch_array($qmax);
                                        $normalisasi = $nilai['nilai'] / $max['max_nilai'];
                                    }else{
                                        $qmin = mysqli_query($conn, "SELECT MIN(nilai) AS min_nilai 
                                            FROM penilaian 
                                            WHERE id_kriteria='$k[id_kriteria]'");

                                        $min = mysqli_fetch_array($qmin);
                                        $normalisasi = $min['min_nilai'] / $nilai['nilai'];
                                    }

                                    $total += $normalisasi * $k['bobot'];
                                }
                            ?>

                            <tr>
                                <td align="center"><?= $no++; ?></td>

                                <td align="center">
                                    <span class="kode-alt">
                                        <?= $a['kode_alternatif']; ?>
                                    </span>
                                </td>

                                <td>
                                    <i class="bi bi-building preferensi-icon"></i>
                                    <?= $a['nama_alternatif']; ?>
                                </td>

                                <td align="center">
                                    <span class="preferensi-badge">
                                        <?= number_format($total, 3); ?>
                                    </span>
                                </td>
                            </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="hasil-preferensi">
                    <h5>
                        <i class="bi bi-check-circle-fill"></i>
                        Hasil Nilai Preferensi
                    </h5>

                    <p>
                        Tabel di atas menunjukkan nilai preferensi setiap alternatif.
                        Nilai ini menjadi dasar untuk proses ranking. Alternatif dengan nilai
                        preferensi terbesar akan menempati posisi tertinggi.
                    </p>

                    <div class="alert alert-light border-start border-4 border-success mb-0">
                        <b>Kesimpulan:</b><br>
                        Nilai preferensi berfungsi sebagai nilai akhir setiap alternatif sebelum
                        dilakukan pengurutan ranking pada metode SAW.
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

$hasil = [];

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
            $qmax = mysqli_query($conn, "SELECT MAX(nilai) AS max_nilai FROM penilaian WHERE id_kriteria='$k[id_kriteria]'");
            $max = mysqli_fetch_array($qmax);
            $normalisasi = $nilai['nilai'] / $max['max_nilai'];
        } else {
            $qmin = mysqli_query($conn, "SELECT MIN(nilai) AS min_nilai FROM penilaian WHERE id_kriteria='$k[id_kriteria]'");
            $min = mysqli_fetch_array($qmin);
            $normalisasi = $min['min_nilai'] / $nilai['nilai'];
        }

        $total += $normalisasi * $k['bobot'];
    }

    $hasil[] = [
        'kode' => $a['kode_alternatif'],
        'nama' => $a['nama_alternatif'],
        'nilai' => $total
    ];
}

usort($hasil, function($a, $b){
    return $b['nilai'] <=> $a['nilai'];
});

$terbaik = $hasil[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Alternatif Terbaik</title>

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
                    <i class="bi bi-trophy-fill"></i>
                    Alternatif Terbaik
                </h4>
                <p class="mb-0">
                    Alternatif terbaik diperoleh dari nilai preferensi tertinggi pada hasil ranking metode SAW.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="../dashboard.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Dashboard
                </a>

                <a href="ranking.php" class="btn btn-next mb-3">
                    <i class="bi bi-bar-chart-fill"></i>
                    Lihat Ranking
                </a>

                <a href="perhitungan.php" class="btn btn-soft mb-3">
                    <i class="bi bi-calculator-fill"></i>
                    Lihat Perhitungan
                </a>

                <div class="terbaik-info">
                    <div class="terbaik-box">
                        <h5>
                            <i class="bi bi-award-fill"></i>
                            Penentuan Alternatif Terbaik
                        </h5>

                        <p>
                            Alternatif terbaik ditentukan berdasarkan nilai preferensi tertinggi.
                            Nilai preferensi diperoleh dari hasil perhitungan metode
                            <b>Simple Additive Weighting (SAW)</b>.
                        </p>

                        <div class="terbaik-rumus">
                            <h6>Dasar Penentuan</h6>
                            <h3>Nilai V<sub>i</sub> Tertinggi = Alternatif Terbaik</h3>

                            <p class="mb-0">
                                Alternatif dengan nilai akhir terbesar dianggap paling sesuai
                                dengan kriteria dan bobot yang telah ditentukan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="best-card text-center mt-4">

                    <div class="best-trophy">
                        <i class="bi bi-trophy-fill"></i>
                    </div>

                    <h6 class="text-muted mt-3">
                        Rekomendasi Tempat Magang Terbaik
                    </h6>

                    <h2 class="best-title">
                        <?= $terbaik['nama']; ?>
                    </h2>

                    <div class="best-score mt-3">
                        Nilai SAW:
                        <span><?= number_format($terbaik['nilai'], 3); ?></span>
                    </div>

                    <p class="best-desc mt-4">
                        Berdasarkan hasil perhitungan menggunakan metode
                        <b>Simple Additive Weighting (SAW)</b>, alternatif
                        <b><?= $terbaik['nama']; ?></b> memperoleh nilai tertinggi,
                        sehingga direkomendasikan sebagai tempat magang terbaik
                        bagi mahasiswa Informatika.
                    </p>

                </div>

                <div class="hasil-terbaik">
                    <h5>
                        <i class="bi bi-check-circle-fill"></i>
                        Kesimpulan
                    </h5>

                    <p class="mb-0">
                        Dari seluruh alternatif yang dievaluasi, <b><?= $terbaik['nama']; ?></b>
                        menjadi alternatif terbaik dengan nilai preferensi
                        <b><?= number_format($terbaik['nilai'], 3); ?></b>.
                        Hasil ini menunjukkan bahwa alternatif tersebut paling memenuhi kriteria
                        pemilihan tempat magang bagi mahasiswa Informatika.
                    </p>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
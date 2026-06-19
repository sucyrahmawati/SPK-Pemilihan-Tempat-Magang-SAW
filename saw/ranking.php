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
            $qmax = mysqli_query($conn, "SELECT MAX(nilai) AS max_nilai 
                FROM penilaian 
                WHERE id_kriteria='$k[id_kriteria]'");

            $max = mysqli_fetch_array($qmax);
            $normalisasi = $nilai['nilai'] / $max['max_nilai'];

        } else {
            $qmin = mysqli_query($conn, "SELECT MIN(nilai) AS min_nilai 
                FROM penilaian 
                WHERE id_kriteria='$k[id_kriteria]'");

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ranking SAW</title>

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
                    <i class="bi bi-bar-chart-fill"></i>
                    Hasil Akhir / Ranking Metode SAW
                </h4>
                <p class="mb-0">
                    Ranking diperoleh dari nilai preferensi yang diurutkan dari nilai terbesar ke nilai terkecil.
                </p>
            </div>

            <div class="card-body p-4">

                <a href="../dashboard.php" class="btn btn-soft mb-3">
                    <i class="bi bi-arrow-left-circle"></i>
                    Kembali ke Dashboard
                </a>

                <a href="perhitungan.php" class="btn btn-next mb-3">
                    <i class="bi bi-calculator-fill"></i>
                    Lihat Nilai Preferensi
                </a>

                <div class="ranking-info">
                    <div class="ranking-box">
                        <h5>
                            <i class="bi bi-sort-down"></i>
                            Proses Perhitungan Ranking
                        </h5>

                        <p>
                            Setelah nilai preferensi setiap alternatif diperoleh, sistem akan mengurutkan
                            nilai tersebut dari yang terbesar ke yang terkecil. Alternatif dengan nilai
                            tertinggi akan menempati peringkat pertama.
                        </p>

                        <div class="ranking-rumus">
                            <h6>Konsep Ranking</h6>
                            <h3>Ranking = Urutkan V<sub>i</sub> dari terbesar ke terkecil</h3>

                            <p class="mb-0">
                                <b>V<sub>i</sub></b> adalah nilai preferensi akhir setiap alternatif.
                                Semakin besar nilai V<sub>i</sub>, maka semakin baik alternatif tersebut.
                            </p>
                        </div>

                        <div class="proses-card mt-3">
                            <h6>Langkah Penentuan Ranking</h6>
                            <ul>
                                <li>Mengambil nilai preferensi dari setiap alternatif.</li>
                                <li>Membandingkan nilai preferensi antar alternatif.</li>
                                <li>Mengurutkan nilai dari yang terbesar ke terkecil.</li>
                                <li>Alternatif dengan nilai tertinggi menjadi ranking pertama.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-hover custom-table">
                        <thead>
                            <tr align="center">
                                <th width="10%">Ranking</th>
                                <th width="15%">Kode</th>
                                <th>Nama Alternatif</th>
                                <th width="20%">Nilai SAW</th>
                                <th width="20%">Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $rank = 1;
                            foreach($hasil as $row){
                            ?>
                            <tr>
                                <td align="center">
                                    <?php if($rank == 1){ ?>
                                        <span class="rank-one">
                                            <i class="bi bi-trophy-fill"></i>
                                            Ranking 1
                                        </span>
                                    <?php }else{ ?>
                                        <span class="rank-badge">
                                            <?= $rank; ?>
                                        </span>
                                    <?php } ?>
                                </td>

                                <td align="center">
                                    <span class="kode-alt">
                                        <?= $row['kode']; ?>
                                    </span>
                                </td>

                                <td>
                                    <i class="bi bi-building ranking-icon"></i>
                                    <?= $row['nama']; ?>
                                </td>

                                <td align="center">
                                    <span class="ranking-score">
                                        <?= number_format($row['nilai'], 3); ?>
                                    </span>
                                </td>

                                <td align="center">
                                    <?php if($rank == 1){ ?>
                                        <span class="best-label">
                                            Alternatif Terbaik
                                        </span>
                                    <?php }else{ ?>
                                        <span class="normal-label">
                                            Alternatif
                                        </span>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
                            $rank++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="hasil-ranking">
                    <h5>
                        <i class="bi bi-trophy-fill"></i>
                        Alternatif Ranking Tertinggi
                    </h5>

                    <h3><?= $hasil[0]['nama']; ?></h3>

                    <p class="mb-0">
                        Berdasarkan hasil perhitungan metode SAW, alternatif terbaik adalah
                        <b><?= $hasil[0]['nama']; ?></b> dengan nilai preferensi
                        <b><?= number_format($hasil[0]['nilai'], 3); ?></b>.
                    </p>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
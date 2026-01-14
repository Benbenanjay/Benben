<?php
$dataKorban = 'listkorban.json';
$dataList = file_exists($dataKorban) ? json_decode(file_get_contents($dataKorban), true) : [];
?> <!--disamping ini untuk MEMANGGIL INPUT DATA ATAU INPUTDATA.PHP, BUKAN NAVBAR YAA ZAINUL-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
</head>
<body>
    <!--dibawah ini, memakai navbar dari bootstrap, Langkah-langkahnya: bootstrap-navbar, scroll sampai ketemu Nav, lalu pilih yang ke 2-->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <h1>Halaman Kedua</h1>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="form.html">Form Tambah Korban</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h1 class="text-center">Tabel para KORBAN</h1>
                <table class="table table-bordered">
                    <thead class="table-secondary">
                        <tr>
                            <th>No</th>
                            <th>Nama Korban</th>
                            <th>Tanggal Kejadian</th>
                            <th>Jumlah Korban</th>
                            <th>Kelamin Korban</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataList as $index => $korban): ?>
                        <tr>
                            <td> <?= $korban['no']?></td>
                            <td> <?= $korban['Parah_banget']?></td>
                            <td> <?= $korban['Buset_dah']?></td>
                            <td> <?= $korban['Gila_parah']?></td>
                            <td> <?= $korban['Kontrol_lah']?></td>
                        </tr>
                        <?php endforeach?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</html>

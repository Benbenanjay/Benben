<?php
function ambildataForm() {
    return [
        "Parah_banget" => $_POST['namaK'] ?? '', //Nama Korban
        "Buset_dah" => $_POST['tglK'] ?? '', //Tanggal Kejadian
        "Gila_parah" => $_POST['jumlahK'] ?? '', //Jumlah Korban
        "Kontrol_lah" => $_POST['KK'] ?? '' //KK itu Kelamin Korban
    ];
}

$dataKorban = 'listkorban.json';

if (file_exists($dataKorban)) {
    $json = file_get_contents($dataKorban);
    $dataList = json_decode($json, true);
} else {
    $dataList = [];
}

$dataBaru = ambildataForm();

$dataBaru['no'] = count($dataList) + 1;

$dataList[] = $dataBaru;

file_put_contents($dataKorban, json_encode($dataList, JSON_PRETTY_PRINT));

echo"<script>
        alert('Data Korban Berhasil Ditambahkan');
        window.location.href='form.html';
    </script>"; //jangan lupa kasih titik koma
exit;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

<h2>Data yang Dikirim dengan Metode POST</h2>

<?php  
    echo "NIM : " . $_POST['nim'] . "<br>";
    echo "Nama : " . $_POST['nama'] . "<br>";
    echo "Tempat Lahir : " . $_POST['tempat_lahir'] . "<br>";
    echo "Tanggal Lahir : " . $_POST['tanggal_lahir'] . "<br>";
    echo "Alamat : " . $_POST['alamat'] . "<br><br>";

    /* ---- Menampilkan Kota menggunakan IF ---- */
    $kota = $_GET['kota'];

    if ($kota == "Semarang") {
        echo "Kota : Semarang<br>";
    } elseif ($kota == "Solo") {
        echo "Kota : Solo<br>";
    } elseif ($kota == "Salatiga") {
        echo "Kota : Salatiga<br>";
    } elseif ($kota == "Kudus") {
        echo "Kota : Kudus<br>";
    } else {
        echo "Kota : Pekalongan<br>";
    }

    /* ---- Menampilkan Jenis Kelamin menggunakan IF ---- */
    $jk = $_POST['jk'];

    if ($jk == "Laki-laki") {
        echo "Jenis Kelamin : Laki-laki<br>";
    } else {
        echo "Jenis Kelamin : Perempuan<br>";
    }
    echo "No HP : " . $_POST['nohp'] . "<br>";
    echo "Umur : " . $_POST['umur'] . "<br>";
    echo "Status : " . $_POST['status'] . "<br>";

    echo "Hobi : ";
    if (!empty($_POST['hobi'])) {
        foreach ($_POST['hobi'] as $h) {
            echo $h . ", ";
        }
    } else {
        echo "Tidak ada";
    }
    echo "<br><br>";
    /* ===================== */

    echo "Email : " . $_POST['email'] . "<br>";
?>
</body>
</html>
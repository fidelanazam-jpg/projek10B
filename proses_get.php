<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input GET</title>
</head>
<body>

<h2>Data yang Dikirim dengan Metode GET</h2>

<?php
    if (empty($_GET) || !isset($_GET['nama'])) {
        echo "<p style='color: red;'>Error: Silakan isi form terlebih dahulu!</p>";
        echo "<a href='F_GET.php'>Kembali ke Form</a>";
        exit;
    }

    function bersihkan($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
    
    echo "NIM : " . bersihkan($_GET['nim'] ?? '') . "<br>";
    echo "Nama : " . bersihkan($_GET['nama'] ?? '') . "<br>";
    echo "Tempat Lahir : " . bersihkan($_GET['tempat_lahir'] ?? '') . "<br>";
    echo "Tanggal Lahir : " . bersihkan($_GET['tanggal_lahir'] ?? '') . "<br>";
    echo "Alamat : " . bersihkan($_GET['alamat'] ?? '') . "<br><br>";

    $kota = $_GET['kota'] ?? '';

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

    $jk = $_GET['jk'] ?? '';

    if ($jk == "Laki-laki") {
        echo "Jenis Kelamin : Laki-laki<br>";
    } else {
        echo "Jenis Kelamin : Perempuan<br>";
    }
    
    echo "No HP : " . bersihkan($_GET['nohp'] ?? '') . "<br>";
    echo "Umur : " . bersihkan($_GET['umur'] ?? '') . "<br>";
    echo "Status : " . bersihkan($_GET['status'] ?? '') . "<br>";

    echo "Hobi : ";
    if (!empty($_GET['hobi'])) {
        foreach ($_GET['hobi'] as $h) {
            echo bersihkan($h) . ", ";
        }
    } else {
        echo "Tidak ada";
    }
    echo "<br><br>";

    echo "Email : " . bersihkan($_GET['email'] ?? '') . "<br>";
?>
</body>
</html>
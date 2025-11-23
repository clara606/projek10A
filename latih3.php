<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silakan identifikasi diri Anda!<br>
    <?php
    // Berikut ini adalah inisiasi beberapa variabel
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Negoro";
    ?>
    <b>Ini adalah kapal federasi Planet USS Enterprise.</b><br>
    <?php
    print ("Saya $namad, $namat, $namab, kapten kapal.<br>");
    print $namad, $namat, $namab;
    echo "<br>";
    echo "saya", $namad, $namat, $namab;
    print "<br> Clarissa Adriana | A12.2024.07213";
    ?>
</body>
</html>
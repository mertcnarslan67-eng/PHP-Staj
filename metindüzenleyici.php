<?php
$metin="";

if (isset($_POST["metin"])) 
    $metin = $_POST["metin"];

    if (isset($_POST["islem"])) {
    $islem = $_POST["islem"];

    if ($islem == "kucuk") {
        $metin = strtolower($metin);
    }

    elseif ($islem == "buyuk") {
        $metin = strtoupper($metin);
    }

    elseif ($islem == "kelime") {
        $metin = ucwords($metin);
    }

    elseif ($islem == "ilk") {
        $metin = ucfirst($metin);
    }
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Metin Düzenleyici</title>
</head>

<body>

<h2>Metin Düzenleyici</h2>

<form method="POST">

    <textarea name="metin" rows="5" cols="40"><?php
        echo htmlspecialchars($metin);
    ?></textarea>

    <br><br>

    <button name="islem" value="kucuk">
        Küçük Harf
    </button>

    <button name="islem" value="buyuk">
        Büyük Harf
    </button>

    <button name="islem" value="kelime">
        Kelimeleri Büyüt
    </button>

    <button name="islem" value="ilk">
        İlk Harfi Büyüt
    </button>

</form>

</body>
</html>

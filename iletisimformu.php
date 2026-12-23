<?php

include "header.php";

?>

<h2>Ana Sayfa</h2>

<p>Benim web siteme hoş geldiniz.</p>

<hr>

<h2>Hakkımızda</h2>

<p>Bu site PHP öğrenmek için hazırlanmıştır.</p>

<hr>

<h2>İletişim Formu</h2>

<form method="POST">

    <input type="text" name="isim" placeholder="Adınız">
    <button type="submit">Gönder</button>
<
</form>

<?php

if (isset($_POST["isim"])) {

    $isim = $_POST["isim"];

    echo "Merhaba " . htmlspecialchars($isim);

}

?>

<hr>

<h2>Arama Formu</h2>

<form method="GET">

    <input type="text" name="arama" placeholder="Arama yap">
    <button type="submit">Ara</button>

</form>

<?php

if (isset($_GET["arama"])) {

    $arama = $_GET["arama"];

    echo "Aranan kelime: " . htmlspecialchars($arama);

}

require "footer.php";

?>
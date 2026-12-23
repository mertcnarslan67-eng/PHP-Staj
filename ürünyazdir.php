
<?php

function urunIsle($satir) {

    $urunler = explode(",", $satir);

    return $urunler;
}

function urunYazdir($urunler) {

    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>Ürün</th>";
    echo "<th>Marka</th>";
    echo "<th>Fiyat</th>";
    echo "</tr>";

    foreach ($urunler as $urun) {

        $bilgiler = urunIsle($urun);

        echo "<tr>";

        foreach ($bilgiler as $bilgi) {
            echo "<td>" . htmlspecialchars($bilgi) . "</td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}

$veriler = [
    "Ayakkabı,Nike,1500",
    "Tişört,Adidas,800",
    "Pantolon,Puma,1200"
];

urunYazdir($veriler);

?>

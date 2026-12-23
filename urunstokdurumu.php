
<?php

$urunler = [
    [
        "ad" => "Koşu Ayakkabısı",
        "marka" => "Nike",
        "fiyat" => 1299.90,
        "stok" => 12
    ],
    [
        "ad" => "Sneaker",
        "marka" => "Adidas",
        "fiyat" => 999.90,
        "stok" => 0
    ],
    [
        "ad" => "Spor Ayakkabı",
        "marka" => "Puma",
        "fiyat" => 1499.90,
        "stok" => 3
    ]
];

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Stok Durumu</title>
</head>
<body>

<h2>Ürün Stok Tablosu</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Ürün</th>
        <th>Marka</th>
        <th>Fiyat</th>
        <th>Stok</th>
        <th>Durum</th>
    </tr>

    <?php foreach ($urunler as $urun) { ?>

        <tr>
            <td><?php echo $urun["ad"]; ?></td>
            <td><?php echo $urun["marka"]; ?></td>
            <td><?php echo $urun["fiyat"]; ?> TL</td>
            <td><?php echo $urun["stok"]; ?></td>

            <td>
                <?php
                if ($urun["stok"] == 0) {
                    echo "Stokta Yok";
                } elseif ($urun["stok"] <= 5) {
                    echo "Az Stok";
                } else {
                    echo "Stokta Var";
                }
                ?>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>

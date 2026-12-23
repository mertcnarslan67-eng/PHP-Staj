<?php

$urunler = [
    [
        "id" => 1,
        "ad" => "Koşu Ayakkabısı",
        "marka" => "Nike",
        "fiyat" => 1299.90,
        "stok" => 12,
        "renkler" => ["siyah", "beyaz"]
    ],
    [
        "id" => 2,
        "ad" => "Sneaker",
        "marka" => "Adidas",
        "fiyat" => 1850.00,
        "stok" => 5,
        "renkler" => ["beyaz", "kırmızı", "lacivert"]
    ],
    [
        "id" => 3,
        "ad" => "Sırt Çantası",
        "marka" => "Puma",
        "fiyat" => 650.00,
        "stok" => 0,
        "renkler" => ["siyah", "gri"]
    ],
    [
        "id" => 4,
        "ad" => "Yürüyüş Ayakkabısı",
        "marka" => "Skechers",
        "fiyat" => 2100.00,
        "stok" => 8,
        "renkler" => ["lacivert"]
    ],
    [
        "id" => 5,
        "ad" => "Bot",
        "marka" => "Lumberjack",
        "fiyat" => 1500.00,
        "stok" => 4,
        "renkler" => ["kahverengi", "siyah"]
    ]
];


$markalar = [
    'Nike',
    'Adidas',
    'Puma',
    'Skechers',
    'Lumberjack'
];


echo "<h3>Ürün Kataloğu</h3>";

echo "Toplam ürün sayısı: " . count($urunler) . "<br>";
echo "2. ürün: " . $urunler[1]["ad"] . " (" . $urunler[1]["marka"] . ")<br>";
echo "2. ürünün 3. rengi: " . $urunler[1]["renkler"][2] . "<br>";
echo "3. ürünün stoğu: " . $urunler[2]["stok"] . "<br>";
echo "İlk ve son marka: " . $markalar[0] . " / " . $markalar[count($markalar) - 1] . "<br>";


$urunler[] = [
    "id" => 6,
    "ad" => "Termos",
    "marka" => "Polaris",
    "fiyat" => 349.00,
    "stok" => 8,
    "renkler" => ["yeşil"]
];

echo "Ekleme sonrası ürün sayısı: " . count($urunler) . "<br>";


echo "<h4>print_r çıktısı</h4>";
echo "<pre>";
print_r($urunler);
echo "</pre>";
?>

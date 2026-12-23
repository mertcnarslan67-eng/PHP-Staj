
<?php

// 1. Değişkenleri tanımlıyoruz

$ad = "Mert";
$soyad = "Arslan";
$unvan = "Yazılım Geliştirme Stajyeri";
$dogumYili = 2008;
$sehir = "İstanbul";
$email = "mertcn.arslan67@gmail.com";
$telefon = "0551 049 86 13";


// 2. Ad ve soyadı birleştiriyoruz

$tamAd = $ad . " " . $soyad;


// 3. Yaşı otomatik hesaplıyoruz

$yas = date('Y') - $dogumYili;

?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Dijital Kartvizitim</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 50px;
        }

        .kart {
            background: white;
            padding: 30px;
            width: 400px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 2px 10px #ccc;
        }

        h1 {
            color: #ff0000;
        }

        p {
            color: #00ffdd;
        }
    </style>
</head>

<body>

    <!-- Dijital Kartvizit -->

    <div class="kart">

        <h1><?php echo htmlspecialchars($tamAd); ?></h1>

        <p><?php echo htmlspecialchars($unvan); ?></p>

        <p>
            <?php echo $yas; ?> yaşında ·
            <?php echo htmlspecialchars($sehir); ?>     </p>

        <p><?php echo htmlspecialchars($email); ?></p>

        <p><?php echo htmlspecialchars($telefon); ?></p>

    </div>


    <!-- Echo ve Print örnekleri -->

    <hr>

    <?php echo "Bu satır echo ile yazıldı."; ?>

    <br>

    <?php print "Bu satır print ile yazıldı."; ?>

    <hr>


    <!-- Tek ve çift tırnak örnekleri -->

    <p>Tek tırnak: <?php echo 'Merhaba $ad'; ?></p>

    <p>Çift tırnak: <?php echo "Merhaba $ad"; ?></p>

</body>

</html>

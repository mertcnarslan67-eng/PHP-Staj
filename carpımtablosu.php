
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Çarpım Tablosu</title>

    <style>
        table {
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        .ozel {
            background-color: lightblue;
        }
    </style>
</head>
<body>

<h2>10x10 Çarpım Tablosu</h2>

<table>

<?php

for ($satir = 1; $satir <= 10; $satir++) {

    echo "<tr>";

    for ($sutun = 1; $sutun <= 10; $sutun++) {

       $sonuc = $satir * $sutun; 

        if ($satir == $sutun) {
            echo "<td class='ozel'><b>$sonuc</b></td>";
        }
        elseif ($satir == 1 || $sutun == 1) {
            echo "<td><b>$sonuc</b></td>";
        }
        else {
            echo "<td>$sonuc</td>";
        }

    }

    echo "</tr>";
}

?>

</table>

</body>
</html>

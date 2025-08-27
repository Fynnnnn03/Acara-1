<?php
$Nama = "Indra Nur Hafiyyan";
$Nim = "E41240465";
echo "Nama : $Nama<br>";
echo "Nim : $Nim<br>";

echo "Tugas 1 : ";
for ($i = 1; $i <= 10; $i++) {
    echo $i * 2 . " ";   
}
echo "<br>Tugas 2 : ";
$x = 12;
for ($j = 1; $j <= 10; $j++) {
    echo $x . " ";
    if ($j % 2 == 1) {
        $x *= 2;   
    } else {
        $x -= 1;   
    }
}
?>

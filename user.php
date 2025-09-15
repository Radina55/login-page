<?php
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];

$e = $a * 10000;
$f = $b * 15000;
$g = $c * 3000;
$h = $d * 5000;

$i = $e + $f + $g + $h;

echo "Total yang harus dibayar: Rp " . number_format($i, 0, ',', '.');
?>

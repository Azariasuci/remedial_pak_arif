<?php

$buku = 5000 * 4;
$pulpen = 3000 * 3;
$penggaris = 4000 * 2;

$subtotal = $buku + $pulpen + $penggaris;

if ($subtotal >= 30000) {
    $diskon = $subtotal * 10 / 100;
} else {
    $diskon = 0;
}

$total_bayar = $subtotal - $diskon;

echo "Subtotal: $subtotal <br>";
echo "Diskon: $diskon <br>";
echo "Total bayar: $total_bayar";

?>

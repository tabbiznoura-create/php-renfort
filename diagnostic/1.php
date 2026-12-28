<?php 
$SUM = 0;
$conteur = 0;

$prices = [8000, 5000, 15000, 3000, 12000];
 for ($i = 0; $i < COUNT($prices); $i++) {
    $SUM = $SUM + $prices[$i];

    if($prices[$i] > 7000) {
        $conteur++;
    }

 }
 echo "Total : " . $SUM . '<br>';
 echo "Prix > 700 : " . $conteur;
?>



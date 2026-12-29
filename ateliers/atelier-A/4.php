<?php

$velos = [
    ['modele' => 'VTT Rockrider', 'prix_jour' => 8000],
    ['modele' => 'Vélo de ville', 'prix_jour' => 5000],
    ['modele' => 'Vélo électrique', 'prix_jour' => 15000],
    ['modele' => 'Vélo enfant', 'prix_jour' => 3000],
    ['modele' => 'VTT Trek', 'prix_jour' => 12000]
];

function formatPrix($centimes) {

    $mad = $centimes / 100;

    return number_format($mad, 2, ',', ' ') . ' MAD';

}

foreach ($velos as $velo) {

    echo $velo['modele'] . ' : ';
    echo formatPrix($velo['prix_jour']);
    echo '<br>';

}

?>
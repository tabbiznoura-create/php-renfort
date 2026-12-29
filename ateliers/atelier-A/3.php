<?php

$velos = [
    ['modele' => 'VTT Rockrider', 'prix_jour' => 8000],
    ['modele' => 'Vélo de ville', 'prix_jour' => 5000],
    ['modele' => 'Vélo électrique', 'prix_jour' => 15000],
    ['modele' => 'Vélo enfant', 'prix_jour' => 3000],
    ['modele' => 'VTT Trek', 'prix_jour' => 12000]
];

function filtrerParPrixMax($velos, $max) {

    $resultat = [];

    foreach ($velos as $velo) {

        if ($velo['prix_jour'] <= $max) {
            $resultat[] = $velo;
        }

    }

    return $resultat;
}

$velosFiltres = filtrerParPrixMax($velos, 8000);

foreach ($velosFiltres as $velo) {
    echo $velo['modele'] . ' : ' . $velo['prix_jour'] . '<br>';
}

?>
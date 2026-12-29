<?php

$velos = [
    ['modele' => 'VTT Rockrider', 'prix_jour' => 8000],
    ['modele' => 'Vélo de ville', 'prix_jour' => 5000],
    ['modele' => 'Vélo électrique', 'prix_jour' => 15000],
    ['modele' => 'Vélo enfant', 'prix_jour' => 3000],
    ['modele' => 'VTT Trek', 'prix_jour' => 12000]
];

$plusCher = $velos[0];

foreach ($velos as $velo) {

    if ($velo['prix_jour'] > $plusCher['prix_jour']) {
        $plusCher = $velo;
    }

}

echo "Le vélo le plus cher est : " . $plusCher['modele'];

?>
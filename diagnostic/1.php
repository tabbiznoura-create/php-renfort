<!-- ateliers/A/1.php -->
<?php

$velos = [
    [
        'modele' => 'VTT Rockrider',
        'prix_jour' => 8000
    ],
    [
        'modele' => 'Vélo de ville',
        'prix_jour' => 5000
    ],
    [
        'modele' => 'Vélo électrique',
        'prix_jour' => 15000
    ],
    [
        'modele' => 'Vélo enfant',
        'prix_jour' => 3000
    ],
    [
        'modele' => 'VTT Trek',
        'prix_jour' => 12000
    ]
];

foreach ($velos as $velo) {
    echo $velo['modele'] . ' : ';
    echo $velo['prix_jour'] . ' centimes/jour';
    echo '<br>';
}

?>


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



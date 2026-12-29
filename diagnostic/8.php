<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=velo_nador;charset=utf8mb4',
    'root',
    ''
);

$sql = "SELECT
            locations.client,
            velos.modele,
            locations.prix_total
        FROM locations
        INNER JOIN velos
        ON locations.velo_id = velos.id";

$stmt = $pdo->query($sql);

$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<table border="1">
    <tr>
        <th>Client</th>
        <th>Vélo</th>
        <th>Prix total</th>
    </tr>

    <?php foreach ($locations as $location) { ?>

        <tr>
            <td><?= htmlspecialchars($location['client']) ?></td>
            <td><?= htmlspecialchars($location['modele']) ?></td>
            <td><?= $location['prix_total'] ?> centimes</td>
        </tr>

    <?php } ?>
</table>
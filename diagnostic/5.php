<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=velo_nador;charset=utf8mb4',
    'root',
    ''
);

$sql = "SELECT modele, prix_jour FROM velos";

$stmt = $pdo->query($sql);

$velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<table border="1">
    <tr>
        <th>Modèle</th>
        <th>Prix par jour</th>
    </tr>

    <?php foreach ($velos as $velo) { ?>
        <tr>
            <td><?= htmlspecialchars($velo['modele']) ?></td>
            <td><?= $velo['prix_jour'] ?></td>
        </tr>
    <?php } ?>
</table>
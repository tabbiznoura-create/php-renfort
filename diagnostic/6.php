<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=velo_nador;charset=utf8mb4',
    'root',
    ''
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $prix = $_POST['prix'] ?? '';

    $sql = "INSERT INTO velos (modele, reference, prix_jour)
            VALUES (:modele, :reference, :prix)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':modele' => $modele,
        ':reference' => $reference,
        ':prix' => $prix
    ]);

    header('Location: 5.php');
    exit;
}

?>

<form method="POST">
    <input type="text" name="modele" placeholder="Modèle" required>
    <input type="text" name="reference" placeholder="Référence" required>
    <input type="text" name="prix" placeholder="Prix" required>

    <button type="submit">Ajouter</button>
</form>
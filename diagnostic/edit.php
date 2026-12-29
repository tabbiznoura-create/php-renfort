<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=velo_nador;charset=utf8mb4',
    'root',
    ''
);

$id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM velos WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$velo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$velo) {
    die('Vélo introuvable');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prix = $_POST['prix'] ?? '';

    $sql = "UPDATE velos SET prix_jour = :prix WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':prix' => $prix,
        ':id' => $id
    ]);

    header('Location: 5.php');
    exit;
}

?>

<form method="POST">
    <input type="text" name="prix"
           value="<?= htmlspecialchars($velo['prix_jour']) ?>">

    <button type="submit">Modifier</button>
</form>
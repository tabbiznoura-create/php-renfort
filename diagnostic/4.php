<?php

$prix = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prix = $_POST['prix'] ?? '';

    if (filter_var($prix, FILTER_VALIDATE_INT) === false
        || $prix < 1000 || $prix > 50000) {

        $erreur = 'Prix invalide';

    } else {
        echo 'Prix accepté : ' . htmlspecialchars($prix);
    }
}

?>

<form method="POST">
    <input type="text" name="prix" value="<?= htmlspecialchars($prix) ?>">
    <button type="submit">Valider</button>
</form>

<p><?= $erreur ?></p>
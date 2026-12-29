<?php

$nom = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
}

?>

<form method="POST">
    <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>">
    <button type="submit">Envoyer</button>
</form>

<?php
if ($nom !== '') {
    echo 'Bonjour ' . htmlspecialchars($nom);
}
?>
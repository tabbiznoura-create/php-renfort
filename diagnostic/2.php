<?php

function formatPrix($centimes) {
    $mad = $centimes / 100;

    return number_format($mad, 2, ',', ' ') . ' MAD';
}

echo formatPrix(8000);

?>
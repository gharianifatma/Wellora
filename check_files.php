<?php

$path = __DIR__ . '/Views/back/users/index.php';

echo "Chemin testé : " . $path . "<br>";

if (file_exists($path)) {
    echo "FICHIER TROUVÉ";
} else {
    echo "FICHIER INTROUVABLE";

    echo "<br><br>Contenu du dossier Views :";

    print_r(scandir(__DIR__ . '/Views/back'));
}
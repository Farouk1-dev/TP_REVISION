<?php

    include 'config.php';
    $filieres = $db->query("SELECT * FROM filieres");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="listeEtudiant.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filiere</title>
</head>
<body>
    <div class="container">
        <h2>Listes des Filières</h2>

        <button onclick="window.location.href='ajouterfiliere.php'">Ajouter une filière</button><br>
        <button onclick="window.location.href='index.php'">Voir les étudiants</button><br>
        <table border="1" cellpadding="10">
            <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Actions</th>
            </tr>

            <?php foreach($filieres as $r): ?>
            <tr>
            <td><?= $r['id'] ?></td>
            <td><?= $r['nom'] ?></td>
            <td>
                <a href="deletefiliere.php?id=<?= $r['id'] ?>" 
                onclick="return confirm('Voulez-vous vraiment supprimer cet étudiants ?')">
                Supprimer
                </a>
                <a href="updatefiliere.php?id=<?= $r['id'] ?>">Modifier</a>
            </td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>
    
</body>
</html>
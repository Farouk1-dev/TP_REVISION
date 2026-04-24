<?php

    include 'config.php';
    $etudiants = $db->query("SELECT * FROM etudiants");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="listeEtudiant.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GenieLogiciel</title>
</head>
<body>

<div class="container">
<h2>Liste des étudiants</h2>

<button onclick="window.location.href='ajouter.php'">Ajouter un étudiant</button><br>
<button onclick="window.location.href='listefiliere.php'">Voir les filières</button><br>
<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Nom</th>
  <th>Prénom</th>
  <th>Filière</th>
  <th>Actions</th>
</tr>

<?php foreach($etudiants as $r): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= $r['nom'] ?></td>
  <td><?= $r['prenom'] ?></td>
  <td><?= $r['filiere_id'] ?></td>

  <td>
    <a href="delete.php?id=<?= $r['id'] ?>" 
    onclick="return confirm('Voulez-vous vraiment supprimer cet étudiants ?')">
    Supprimer
    </a>
    <a href="update.php?id=<?= $r['id'] ?>">Modifier</a>
  </td>
</tr>
<?php endforeach; ?>

</table>
<!--<a href="ajouter.php">Ajouter un étudiant</a>-->
</div>
</body>
</html>
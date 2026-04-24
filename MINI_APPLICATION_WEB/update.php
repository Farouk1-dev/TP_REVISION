<?php

    include 'config.php';
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // récupérer id
    $id = $_GET['id'] ?? $_POST['id'] ?? null;

    
    
    // récupérer données
    $stmt = $db->prepare("SELECT * FROM etudiants WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if(!$data){
        die("Réservation introuvable");
    }

    // modification
    if(isset($_POST['update'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere_id = $_POST['filiere_id'];

    $sql = "UPDATE etudiants SET 
        nom=?, prenom=?, filiere_id=?
        WHERE id=?";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $nom,
        $prenom,
        $filiere_id,
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style.css" rel="stylesheet">
    <title>GenieLogiciel</title>
</head>
<body>
    <form method="POST">
    
    <input type="hidden" name="id" value="<?= $id ?>">

    Nom: <input type="text" name="nom" value="<?= $data['nom'] ?>"><br><br>
    Prénom: <input type="text" name="prenom" value="<?= $data['prenom'] ?>"><br><br>

    Filière:
    <select name="filiere_id">
        <option value="01" <?= $data['filiere_id']=="01" ? "selected" : "" ?>>SIL</option>
        <option value="02" <?= $data['filiere_id']=="02" ? "selected" : "" ?>>SI</option>
        <option value="03" <?= $data['filiere_id']=="03" ? "selected" : "" ?>>RIT</option>
        <option value="04" <?= $data['filiere_id']=="04" ? "selected" : "" ?>>Reseau</option>
    </select><br><br>

    <button type="submit" name="update">Modifier</button>
    </form><br>
    <button onclick="window.location.href='index.php'">Annuler</button><br>
</body>
</html>
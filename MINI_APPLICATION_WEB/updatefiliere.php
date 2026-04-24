<?php

    include 'config.php';
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // récupérer id
    $id = $_GET['id'] ?? $_POST['id'] ?? null;

    
    
    // récupérer données
    $stmt = $db->prepare("SELECT * FROM filieres WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if(!$data){
        die("Filiere introuvable");
    }

    // modification
    if(isset($_POST['update'])){

    $nom = $_POST['nom'];

    $sql = "UPDATE filieres SET 
        nom=?
        WHERE id=?";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $nom,
        $id
    ]);

    header("Location: listefiliere.php");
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

    <button type="submit" name="update">Modifier</button>
    </form><br>
    <button onclick="window.location.href='listefiliere.php'">Annuler</button><br>
</body>
</html>
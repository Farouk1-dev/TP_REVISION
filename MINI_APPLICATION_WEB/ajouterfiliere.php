<?php

try{
    include 'config.php';

    if(isset($_POST['ajouter'])){

        // Récupération
        $nom = $_POST['nom'] ?? "";

        // Vérification
        if(empty($nom)){
            echo "❌ Veuillez remplir le champ filière";
        } else {

            $sql = "INSERT INTO filieres
            (nom)
            VALUES (?)";

            $req = $db->prepare($sql);

            $req->execute([
                $nom
            ]);
            header("Location: listefiliere.php");
            echo "Filière enregistré avec succès !";
        }
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filière</title>
</head>
<body>
    <form method="POST" action="ajouterfiliere.php">
        <br>
        <label>Filière:</label><br>
        <input type="hidden" name="id" value="<?=$id?>"><br>
        <input type="text" placeholder="Nom de la filière" name="nom" value="<?=$nom?>"><br><br>
        <button type="submit" name="ajouter">Ajouter</button>
    </form><br>
    <button onclick="window.location.href='listefiliere.php'">Annuler</button><br>
</body>
</html>
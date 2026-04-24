<?php

try{
    include 'config.php';

    if(isset($_POST['ajouter'])){

        // Récupération
        $nom = $_POST['nom'] ?? "";
        $prenom = $_POST['prenom'] ?? "";
        $filiere_id = $_POST['filiere_id'] ?? "";

        // Vérification
        if(empty($nom) || empty($prenom) || empty($filiere_id)){
            echo "❌ Veuillez remplir tous les champs obligatoires";
        } else {

            $sql = "INSERT INTO etudiants
            (nom, prenom, filiere_id)
            VALUES (?,?,?)";

            $req = $db->prepare($sql);

            $req->execute([
                $nom,
                $prenom,
                $filiere_id
            ]);
            header("Location: index.php");
            echo "Etudiant enregistré avec succès !";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style.css" rel="stylesheet">
    <title>GenieLogiciel</title>
</head>
<body>
    <form method="POST" action="ajouter.php">
    <input type="hidden" name="id"><br><br>
    <input type="text" placeholder="Entrer votre nom" name="nom" value="<?=$nom?>"><br><br>
    <input type="text" placeholder="Entrer votre prenom" name="prenom" value="<?=$prenom?>"><br><br>
    <label>Filière</label>
      <select name="filiere_id">
        <option value="" disabled selected>-- Choisir une filière --</option>
        <option value="01">SIL</option>
        <option value="02">SI</option>
        <option value="03">TIR</option>
        <option value="04">Reseau</option>
      </select><br><br>
    <button type="submit" name="ajouter">Ajouter</button>
    </form><br>
    <button onclick="window.location.href='index.php'">Annuler</button><br>
</body>
</html>
<?php

    include 'config.php';
    //$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'];

    $db->exec("DELETE FROM etudiants WHERE id = $id");

    header("Location: index.php");
?>
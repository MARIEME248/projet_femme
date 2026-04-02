<?php
session_start();
require "config.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    
    // 1. On récupère le nom de la photo pour la supprimer du dossier
    $query = $conn->prepare("SELECT photo FROM femmes_inspirantes WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $data = $result->fetch_assoc();

    if($data && !empty($data['photo'])){
        $chemin = "uploads/" . $data['photo'];
        if(file_exists($chemin)) {
            unlink($chemin); // Supprime le fichier physique
        }
    }

    // 2. On supprime la ligne dans la base de données
    $delete = $conn->prepare("DELETE FROM femmes_inspirantes WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
}

// Redirection vers le dashboard admin
header("Location: admin.php?msg=deleted");
exit;
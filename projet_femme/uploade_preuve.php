<?php
session_start();
require "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['preuve_file'])) {
    $id_inv = intval($_POST['id_inv']);
    
    $dossier = "uploads/preuves/";
    if (!is_dir($dossier)) mkdir($dossier, 0777, true);

    $extension = pathinfo($_FILES["preuve_file"]["name"], PATHINFO_EXTENSION);
    $nom_fichier = "preuve_" . $id_inv . "_" . time() . "." . $extension;
    $chemin_complet = $dossier . $nom_fichier;

    if (move_uploaded_file($_FILES["preuve_file"]["tmp_name"], $chemin_complet)) {
        // On met à jour le chemin dans la BDD
        $stmt = $conn->prepare("UPDATE investissements SET preuve_url = ?, statut = 'en attente' WHERE id_inv = ?");
        $stmt->bind_param("si", $chemin_complet, $id_inv);
        $stmt->execute();

        header("Location: dashboard_investisseur.php?success=1");
    } else {
        echo "Erreur lors du transfert du fichier.";
    }
}
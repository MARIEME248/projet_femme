<?php
session_start();
require "config.php";

// 1. SÉCURITÉ : Vérifier si c'est bien l'admin qui fait la modif
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès refusé : Vous n'avez pas les droits nécessaires.");
}

// 2. Vérifier si les données du formulaire sont présentes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_projet'], $_POST['nouvelle_etape'])) {
    
    $id_projet = intval($_POST['id_projet']);
    $nouvelle_etape = $_POST['nouvelle_etape'];

    // 3. Préparer la requête SQL pour mettre à jour la colonne etape_suivi
    $sql = "UPDATE projets SET etape_suivi = ? WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("si", $nouvelle_etape, $id_projet);
        
        if ($stmt->execute()) {
            // 4. Succès : Redirection vers la page de détails avec un message de confirmation
            header("Location: projet_detail.php?id=" . $id_projet . "&msg=updated");
            exit();
        } else {
            echo "Erreur lors de la mise à jour : " . $conn->error;
        }
    } else {
        echo "Erreur de préparation de la requête : " . $conn->error;
    }
} else {
    // Si on arrive sur ce fichier sans passer par le formulaire
    header("Location: admin.php");
    exit();
}
?>
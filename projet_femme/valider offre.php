<?php
session_start();
require "config.php";

// Vérification de sécurité
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id_offre = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'accepte') {
        // L'offre est acceptée par l'entrepreneure. 
        // Elle passe en statut 'accepte' pour que l'investisseur puisse envoyer les fonds.
        $sql = "UPDATE investissements SET statut = 'accepte' WHERE id_inv = ?";
    } 
    elseif ($action === 'refuse') {
        $sql = "UPDATE investissements SET statut = 'refuse' WHERE id_inv = ?";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_offre);

    if ($stmt->execute()) {
        // Redirection vers le dashboard avec un message de succès
        header("Location: dashboard_entrepreneure.php?msg=updated");
    } else {
        echo "Erreur lors de la mise à jour : " . $conn->error;
    }
} else {
    header("Location: dashboard_entrepreneure.php");
}
?>
<?php
session_start();
require "config.php";

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id_inv = intval($_GET['id']);
    $action = $_GET['action']; // 'accepte' ou 'refuse'

    // Sécurité : vérifier que le projet appartient bien à l'entrepreneure connectée
    $sql = "UPDATE investissements i 
            JOIN projets p ON i.id_projet = p.id 
            SET i.statut_offre = ? 
            WHERE i.id_inv = ? AND p.entrepreneure_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $action, $id_inv, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        header("Location: dashboard_entrepreneure.php?msg=offre_mise_a_jour");
    }
}
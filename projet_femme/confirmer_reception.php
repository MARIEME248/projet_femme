<?php
session_start();
require "config.php";

// 1. VÉRIFICATION SÉCURITÉ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

// On change $_POST en $_GET car ton bouton est un lien <a>
if (isset($_GET['id'])) {
    
    $id_invest = intval($_GET['id']);
    $user_id = (int)$_SESSION['user_id'];

    /* 2. SÉCURITÉ : Vérification de la propriété */
    $sql_check = "SELECT i.id_inv 
                  FROM investissements i 
                  JOIN projets p ON i.id_projet = p.id 
                  WHERE i.id_inv = ? AND p.entrepreneure_id = ?";
    
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $id_invest, $user_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        
        /* 3. MISE À JOUR : On valide enfin ! */
        // On met à jour 'statut' pour l'affichage et 'statut_offre' pour l'historique
        $sql_update = "UPDATE investissements SET 
                       statut = 'valide', 
                       statut_offre = 'reçu confirmé',
                       confirmation_entrepreneure = 1 
                       WHERE id_inv = ?";
                       
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("i", $id_invest);
        
        if ($stmt_update->execute()) {
            header("Location: dashboard_entrepreneure.php?msg=success");
            exit();
        } else {
            die("Erreur technique : " . $conn->error);
        }
        
    } else {
        die("Erreur : Accès non autorisé à cet investissement.");
    }
} else {
    header("Location: dashboard_entrepreneure.php");
    exit();
}
?>
<?php
// 1. Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Connexion à la base de données
require "config.php";

// 4. VERIFICATION DE SECURITÉ
// Si le rôle n'est pas 'admin', on arrête tout.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Décommente la ligne suivante pour voir si c'est un problème de session :
    // die("Erreur : Vous n'êtes pas reconnu comme admin. Rôle actuel : " . ($_SESSION['role'] ?? 'Aucun'));
    header("Location: login.php");
    exit();
}

// 5. TRAITEMENT
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $nouvelle_etape = "";

    if ($action === 'valider') {
        $nouveau_statut = 'Approuve';
        $nouvelle_etape = "Recherche d'investisseurs"; // Correspond à ton image_5a662a.png
    } elseif ($action === 'rejeter') {
        $nouveau_statut = 'Rejete';
        $nouvelle_etape = "Analyse du dossier"; // Retour à la case départ
    } else {
        die("Action non reconnue.");
    }

    // Requête SQL mise à jour (statut + etape_suivi)
    $sql = "UPDATE projets SET statut = ?, etape_suivi = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("ssi", $nouveau_statut, $nouvelle_etape, $id);
        
        if ($stmt->execute()) {
            // Succès : Redirection vers le dashboard admin
            header("Location: admin.php?msg=success");
            exit();
        } else {
            die("Erreur lors de l'exécution SQL : " . $stmt->error);
        }
    } else {
        die("Erreur de préparation SQL : " . $conn->error);
    }
} else {
    die("Paramètres ID ou Action manquants dans l'URL.");
}
?>
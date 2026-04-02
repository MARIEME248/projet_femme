<?php
// 1. Activer l'affichage des erreurs pour ne plus avoir de page blanche
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require "config.php"; // Assure-toi que ce fichier définit bien la variable $conn

// 2. Vérification de la session
if (!isset($_SESSION['user_id'])) {
    die("Erreur : Vous n'êtes pas connecté. <a href='login.php'>Se connecter</a>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3. Récupération des données
    $projet_id = isset($_POST['projet_id']) ? intval($_POST['projet_id']) : 0;
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $mon_id = $_SESSION['user_id'];
    $mon_role = $_SESSION['role'];

    // 4. Vérifications de base
    if ($projet_id <= 0) {
        die("Erreur : L'ID du projet est invalide ($projet_id).");
    }
    if (empty($message)) {
        die("Erreur : Le message est vide.");
    }

    // 5. Récupération de l'entrepreneure propriétaire du projet
    $stmt_p = $conn->prepare("SELECT entrepreneure_id FROM projets WHERE id = ?");
    $stmt_p->bind_param("i", $projet_id);
    $stmt_p->execute();
    $res_p = $stmt_p->get_result()->fetch_assoc();

    if (!$res_p) {
        die("Erreur : Le projet n'existe pas.");
    }
    $entrepreneure_id = $res_p['entrepreneure_id'];

    // 6. Détermination de l'ID de l'investisseur
    if ($mon_role === 'investisseur') {
        $investisseur_id = $mon_id;
    } else {
        // Si c'est l'entrepreneure qui répond, on récupère l'ID de l'investisseur (passé en hidden)
        $investisseur_id = isset($_POST['investisseur_id']) ? intval($_POST['investisseur_id']) : 0;

        // Sécurité : si ID 0, on cherche le dernier investisseur ayant écrit sur ce projet
        if ($investisseur_id === 0) {
            $stmt_inv = $conn->prepare("SELECT investisseur_id FROM commentaires_prives WHERE projet_id = ? AND investisseur_id != 0 ORDER BY id DESC LIMIT 1");
            $stmt_inv->bind_param("i", $projet_id);
            $stmt_inv->execute();
            $res_inv = $stmt_inv->get_result()->fetch_assoc();
            $investisseur_id = $res_inv['investisseur_id'] ?? 0;
        }
    }

    // 7. Vérification finale avant insertion (Evite les erreurs de clé étrangère)
    if ($investisseur_id <= 0) {
        die("Erreur : Impossible d'identifier l'investisseur pour cette discussion.");
    }

    // 8. INSERTION SQL
    $sql = "INSERT INTO commentaires_prives (projet_id, entrepreneure_id, investisseur_id, message, envoyeur_role, date_envoi) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iiiss", $projet_id, $entrepreneure_id, $investisseur_id, $message, $mon_role);
        
        if ($stmt->execute()) {
            // Succès : redirection vers la page du projet
            header("Location: projet_detail.php?id=" . $projet_id . "&success=1");
            exit();
        } else {
            die("Erreur lors de l'exécution SQL : " . $stmt->error);
        }
    } else {
        die("Erreur lors de la préparation SQL : " . $conn->error);
    }

} else {
    // Si on arrive sur cette page sans POST, on redirige
    header("Location: projets.php");
    exit();
}
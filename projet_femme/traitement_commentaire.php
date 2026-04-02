<?php
session_start();
require "config.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    die("Vous devez être connecté pour envoyer un message.");
}

// Vérifier si les données sont reçues
// NOTE : On vérifie 'message' et 'projet_id' (les noms utilisés dans ton formulaire)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'], $_POST['projet_id'])) {
    
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    $id_projet = intval($_POST['projet_id']);
    $contenu = trim($_POST['message']);

    if (!empty($contenu)) {
        // 1. On récupère l'ID de l'entrepreneure propriétaire du projet
        $res_owner = $conn->query("SELECT entrepreneure_id FROM projets WHERE id = $id_projet");
        $owner = $res_owner->fetch_assoc();
        
        if (!$owner) {
            die("Projet introuvable.");
        }

        $ent_id = $owner['entrepreneure_id'];
        $inv_id = ($user_role === 'investisseur') ? $user_id : 0; 
        // Note : Si c'est l'investisseur qui écrit, l'ID est son user_id.

        // 2. Préparation de l'insertion dans la table de MESSAGERIE PRIVÉE
        $stmt = $conn->prepare("INSERT INTO commentaires_prives (projet_id, entrepreneure_id, investisseur_id, message, envoyeur_role, date_envoi) VALUES (?, ?, ?, ?, ?, NOW())");
        
        // On lie les paramètres (i = int, s = string)
        $stmt->bind_param("iiiss", $id_projet, $ent_id, $inv_id, $contenu, $user_role);
        
        if ($stmt->execute()) {
            // REDIRECTION : On envoie l'utilisateur vers la messagerie pour voir son message
            header("Location: messages.php?chat_with=" . $ent_id);
            exit();
        } else {
            echo "Erreur lors de l'envoi : " . $conn->error;
        }
    } else {
        header("Location: details_projet.php?id=" . $id_projet);
        exit();
    }
} else {
    // Si on accède au fichier sans POST, on ne va pas sur envoyer_sms, on retourne aux projets
    header("Location: projets.php");
    exit();
}
?>
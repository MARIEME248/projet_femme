<?php
session_start();
require "config.php";

// 1. SÉCURITÉ : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. RÉCUPÉRATION ET NETTOYAGE DES DONNÉES
    $projet_id = intval($_POST['projet_id']);
    $auteur_id = $_SESSION['user_id'];
    $auteur_role = $_SESSION['role']; // 'investisseur' ou 'entrepreneure'
    $texte = trim(htmlspecialchars($_POST['texte']));

    if (!empty($texte) && $projet_id > 0) {
        // 3. INSERTION DANS LA BASE DE DONNÉES
        $stmt = $conn->prepare("INSERT INTO commentaires (projet_id, auteur_id, auteur_role, texte) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $projet_id, $auteur_id, $auteur_role, $texte);

        if ($stmt->execute()) {
            // Succès : on retourne sur la page du projet avec une ancre vers les commentaires
            header("Location: details_projet.php?id=" . $projet_id . "#commentaires");
            exit;
        } else {
            echo "Erreur lors de l'envoi du commentaire.";
        }
    } else {
        // Si le texte est vide, on renvoie simplement en arrière
        header("Location: details_projet.php?id=" . $projet_id);
        exit;
    }
} else {
    // Si on tente d'accéder au fichier directement sans POST
    header("Location: index.php");
    exit;
}
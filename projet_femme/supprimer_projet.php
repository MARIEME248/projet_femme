<?php
session_start();

// 1. CONNEXION BDD
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// 2. SÉCURITÉ : Vérifier la connexion
if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }

// 3. TRAITEMENT
if (isset($_GET['id'])) {
    $id_projet = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // On vérifie d'abord que le projet appartient bien à cette entrepreneure
    $verif = $bdd->prepare("SELECT photo FROM projets WHERE id = ? AND entrepreneure_id = ?");
    $verif->execute([$id_projet, $user_id]);
    $projet = $verif->fetch();

    if ($projet) {
        // Supprimer le fichier image du dossier uploads pour gagner de la place
        $chemin_image = "uploads/" . $projet['photo'];
        if (file_exists($chemin_image)) {
            unlink($chemin_image);
        }

        // Supprimer le projet de la base de données
        $delete = $bdd->prepare("DELETE FROM projets WHERE id = ?");
        $delete->execute([$id_projet]);

        header('Location: dashboard_entrepreneure.php?msg=deleted');
    } else {
        // Tentative de suppression d'un projet qui ne lui appartient pas
        header('Location: dashboard_entrepreneure.php?error=unauthorized');
    }
} else {
    header('Location: dashboard_entrepreneure.php');
}
exit();
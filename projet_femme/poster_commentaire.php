<?php
session_start();
require "config.php";

// Vérification de la connexion
if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_pro'])) {
    
    $id_pro = (int)$_POST['id_pro'];
    $message = htmlspecialchars($_POST['descrip_com']);
    $id_auteur = $_SESSION['id'];
    $type_auteur = $_SESSION['role']; // Doit être 'entrepreneur' ou 'investisseur'

    // LOGIQUE DE DESTINATION
    if ($type_auteur == 'investisseur') {
        // Si c'est un investisseur, le destinataire est TOUJOURS l'entrepreneuse du projet
        $stmt_projet = $conn->prepare("SELECT id_entrepreneur FROM projets WHERE id = ?");
        $stmt_projet->bind_param("i", $id_pro);
        $stmt_projet->execute();
        $result = $stmt_projet->get_result();
        $projet = $result->fetch_assoc();
        $id_destinataire = $projet['id_entrepreneur'];
        $type_destinataire = 'entrepreneur';
    } else {
        // Si c'est l'entrepreneuse qui répond, le destinataire est l'investisseur spécifié dans le formulaire
        $id_destinataire = (int)$_POST['id_destinataire'];
        $type_destinataire = 'investisseur';
    }

    // INSERTION DANS LA TABLE COMMENTAIRE
    // Selon votre MCD : ref_com, descrip_com, id_pro, id_auteur, type_auteur, id_destinataire
    $sql = "INSERT INTO commentaire (descrip_com, id_pro, id_auteur, type_auteur, id_destinataire) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siisi", $message, $id_pro, $id_auteur, $type_auteur, $id_destinataire);

    if ($stmt->execute()) {
        header("Location: projet_details.php?id=$id_pro&success=msg_sent");
    } else {
        echo "Erreur lors de l'envoi : " . $conn->error;
    }
}
?>
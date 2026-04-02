<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'investisseur') {
    die("Erreur : Accès non autorisé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pro = isset($_POST['id_pro']) ? intval($_POST['id_pro']) : 0;
    $montant = isset($_POST['montant']) ? floatval($_POST['montant']) : 0;
    $id_investisseur = $_SESSION['user_id'];

    if ($id_pro <= 0 || $montant <= 0 || empty($_FILES['preuve']['name'])) {
        die("Erreur : Formulaire incomplet.");
    }

    // Vérifier que le projet existe
    $check = $conn->prepare("SELECT id FROM projets WHERE id = ?");
    $check->bind_param("i", $id_pro);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        die("Erreur : Projet inexistant.");
    }
    $check->close();

    // Sécurité upload
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($_FILES['preuve']['type'], $allowed_types)) {
        die("Erreur : Type de fichier non autorisé.");
    }

    if ($_FILES['preuve']['size'] > $max_size) {
        die("Erreur : Fichier trop volumineux.");
    }

    $dossier = "uploads/";
    if (!is_dir($dossier)) {
        mkdir($dossier, 0755, true);
    }

    $extension = strtolower(pathinfo($_FILES["preuve"]["name"], PATHINFO_EXTENSION));
    $nom_fichier = "preuve_" . time() . "_" . $id_investisseur . "." . $extension;
    $chemin_complet = $dossier . $nom_fichier;

    if (move_uploaded_file($_FILES["preuve"]["tmp_name"], $chemin_complet)) {

        $stmt = $conn->prepare("INSERT INTO investissements 
            (id_projet, id_investisseur, montant, preuve_url, statut, date_investissement) 
            VALUES (?, ?, ?, ?, 'en attente', NOW())");

        // i = int, d = double, s = string
        $stmt->bind_param("iids", $id_pro, $id_investisseur, $montant, $chemin_complet);

        if ($stmt->execute()) {
            header("Location: details_projet.php?id=$id_pro&msg=success");
            exit();
        } else {
            die("Erreur SQL : " . $stmt->error);
        }

        $stmt->close();

    } else {
        die("Erreur : Upload impossible.");
    }
}
?>
<?php
session_start();
require "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pro = intval($_POST['projet_id']);
    $montant = intval($_POST['montant_investi']);
    $ref = htmlspecialchars($_POST['ref_vir']);
    $investisseur_id = $_SESSION['user_id'];

    // Gestion de l'image (preuve de virement)
    $preuve_nom = "";
    if (isset($_FILES['preuve_img']) && $_FILES['preuve_img']['error'] == 0) {
        $preuve_nom = time() . "_" . $_FILES['preuve_img']['name'];
        move_uploaded_file($_FILES['preuve_img']['tmp_name'], "uploads/" . $preuve_nom);
    }

    // On utilise les noms de ton MCD : montant, ref_vir, statut_vir
    $sql = "INSERT INTO investir (id_pro, id_inves, montant, ref_vir, statut_vir, date_inves, preuve_img) 
            VALUES (?, ?, ?, ?, 'en_attente', NOW(), ?)";
    
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$id_pro, $investisseur_id, $montant, $ref, $preuve_nom]);

    header("Location: details_projet.php?id=$id_pro&statut=success");
}
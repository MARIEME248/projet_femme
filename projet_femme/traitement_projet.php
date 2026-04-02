<?php
session_start();
require "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Synchronisation avec les 'name' de ton formulaire HTML
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $cout_projet = floatval($_POST['cout_projet']); // name="cout_projet" dans le HTML
    $secteur = htmlspecialchars($_POST['secteur']);
    
    if ($secteur === "Autre" && isset($_POST['secteur_autre'])) {
        $secteur = htmlspecialchars($_POST['secteur_autre']);
    }
    
    $id_ent = $_SESSION['user_id'];
    $target_dir = "uploads/";

    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    // Upload Image (Nom de la colonne dans ta base : photo)
    $photo_name = "";
    if (isset($_FILES['img_projet']) && $_FILES['img_projet']['error'] === 0) {
        $photo_name = time() . "_img_" . basename($_FILES['img_projet']['name']);
        move_uploaded_file($_FILES['img_projet']['tmp_name'], $target_dir . $photo_name);
    }

    // Upload Business Plan
    $bp_name = "";
    if (isset($_FILES['business_plan']) && $_FILES['business_plan']['error'] === 0) {
        $bp_name = time() . "_bp_" . basename($_FILES['business_plan']['name']);
        move_uploaded_file($_FILES['business_plan']['tmp_name'], $target_dir . $bp_name);
    }

    // REQUÊTE SYNCHRONISÉE AVEC TA CAPTURE D'ÉCRAN
    // Colonnes : entrepreneure_id, titre, description, photo, business_plan, secteur, cout_projet
    $sql = "INSERT INTO projets (entrepreneure_id, titre, description, photo, business_plan, secteur, cout_projet, date_creation, statut) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'Approuve')";
    
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // "isssssd" = int, string, string, string, string, string, double
        $stmt->bind_param("isssssd", $id_ent, $titre, $description, $photo_name, $bp_name, $secteur, $cout_projet);
        
        if($stmt->execute()){
            header("Location: dashboard_entrepreneure.php?status=success");
            exit();
        } else {
            die("Erreur d'exécution : " . $stmt->error);
        }
    } else {
        die("Erreur de préparation : " . $conn->error);
    }
}
?>
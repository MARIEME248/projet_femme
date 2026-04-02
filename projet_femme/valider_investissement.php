<?php
session_start();
require "config.php";

if(isset($_GET['id'])) {
    $id_inv = intval($_GET['id']);
    
    // 1. Récupérer le montant de cet investissement et l'ID du projet
    $req = $conn->query("SELECT id_projet, montant FROM investissements WHERE id_inv = $id_inv");
    $data = $req->fetch_assoc();
    
    if($data) {
        $id_p = $data['id_projet'];
        $montant = $data['montant'];

        // 2. METTRE À JOUR LE STATUT (Pour le SUM dans l'admin)
        // On force le statut à 'valide' sans accent
        $conn->query("UPDATE investissements SET statut = 'valide' WHERE id_inv = $id_inv");

        // 3. METTRE À JOUR LE PROJET (Fond récolté)
        // On ajoute le montant de l'investissement au cumul déjà présent
        $conn->query("UPDATE projets SET montant_actuel = montant_actuel + $montant WHERE id = $id_p");

        // 4. Redirection vers le dashboard avec un message de succès
        header("Location: dashboard_entrepreneure.php?statut=misajour");
        exit();
    }
}
?>
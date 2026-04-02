<?php
session_start();
require "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    
    $id_projet = intval($_POST['projet_id']);
    $id_investisseur = intval($_SESSION['user_id']);
    
    // On récupère le montant (vérifiez bien le 'name' dans votre HTML)
    $montant = isset($_POST['montant_saisi']) ? floatval($_POST['montant_saisi']) : 
              (isset($_POST['montant_investi']) ? floatval($_POST['montant_investi']) : 0);
    
    $taux = isset($_POST['taux_interet']) ? floatval($_POST['taux_interet']) : 
           (isset($_POST['taux']) ? floatval($_POST['taux']) : 0);

    if ($montant <= 0) {
        die("Erreur : Le montant est invalide.");
    }

    // On n'insère QUE les colonnes dont on est sûr à 100%
    // La date se remplira toute seule si votre colonne a 'CURRENT_TIMESTAMP' par défaut
    $sql = "INSERT INTO investissements (id_projet, id_investisseur, montant, taux_interet, statut) 
            VALUES (?, ?, ?, ?, 'valide')";
    
    $stmt = $conn->prepare($sql);
    
    // "iidd" pour : id_projet(i), id_investisseur(i), montant(d), taux(d)
    $stmt->bind_param("iidd", $id_projet, $id_investisseur, $montant, $taux);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Investissement de " . number_format($montant, 0, ',', ' ') . " FCFA enregistré !');
                window.location.href='details_projet.php?id=$id_projet';
              </script>";
    } else {
        echo "Erreur SQL : " . $conn->error;
    }
}
?>
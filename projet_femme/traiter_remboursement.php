<?php
session_start();

// 1. Connexion à la base de données
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_investissement = intval($_POST['id_investissement']);
    $montant = floatval($_POST['montant']);
    $nom_fichier_final = null;

    // 2. Gestion de l'upload du fichier
    if (isset($_FILES['preuve_paiement']) && $_FILES['preuve_paiement']['error'] == 0) {
        
        // Dossier de destination (doit correspondre au dashboard)
        $dossier_destination = 'uploads/preuves/';
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($dossier_destination)) {
            mkdir($dossier_destination, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['preuve_paiement']['name'], PATHINFO_EXTENSION));
        $extensions_autorisees = array('jpg', 'jpeg', 'png', 'pdf');

        if (in_array($extension, $extensions_autorisees)) {
            // Création d'un nom unique pour éviter d'écraser d'anciens fichiers
            $nom_fichier_final = "recu_" . time() . "_" . uniqid() . "." . $extension;
            $chemin_complet = $dossier_destination . $nom_fichier_final;

            if (move_uploaded_file($_FILES['preuve_paiement']['tmp_name'], $chemin_complet)) {
                // Succès de l'upload
            } else {
                die("Erreur lors du déplacement du fichier.");
            }
        } else {
            die("Format de fichier non autorisé.");
        }
    }

    // 3. Insertion dans la table 'remboursements'
    // On utilise les noms de colonnes vus dans votre base de données
    try {
        $sql = "INSERT INTO remboursements (id_investissement, montant_rembourse, preuve_paiement, date_remboursement) 
                VALUES (?, ?, ?, NOW())";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$id_investissement, $montant, $nom_fichier_final]);

        // Redirection avec succès
        header("Location: dashboard_entrepreneure.php?statut=success");
        exit;
    } catch (Exception $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
}
?>
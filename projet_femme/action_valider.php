<?php
session_start();

// 1. CONNEXION À LA BASE DE DONNÉES
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

// 2. SÉCURITÉ : Vérifier si c'est bien l'admin qui agit
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: connexion.php');
    exit();
}

// 3. RÉCUPÉRATION DES PARAMÈTRES DANS L'URL
if (isset($_GET['type']) && isset($_GET['id']) && isset($_GET['statut'])) {
    
    $id = intval($_GET['id']);
    $type = $_GET['type']; // 'entre' (entrepreneure) ou 'inves' (investisseur)
    $nouveau_statut = $_GET['statut']; // 'Valide' ou 'Refuse'

    // Détermination de la table cible
    $table = ($type === 'entre') ? 'entrepreneures' : 'investisseurs';

    if ($nouveau_statut === 'Valide') {
        // ACTION : VALIDER LE COMPTE
        $req = $bdd->prepare("UPDATE $table SET statut = 'Valide' WHERE id = ?");
        $req->execute([$id]);
        $result = "succes_validation";
    } 
    else {
        // ACTION : REFUSER / SUPPRIMER
        // On supprime l'entrée pour ne pas polluer la BDD avec des inscriptions rejetées
        $req = $bdd->prepare("DELETE FROM $table WHERE id = ?");
        $req->execute([$id]);
        $result = "succes_refus";
    }

    // 4. REDIRECTION VERS LA PAGE DE VALIDATION AVEC UN MESSAGE
    header("Location: valider_inscriptions.php?msg=" . $result);
    exit();

} else {
    // Si tentative d'accès direct au fichier sans paramètres
    header("Location: valider_inscriptions.php");
    exit();
}

require "config.php";

if ($_SESSION['role'] !== 'entrepreneure') { die("Accès refusé"); }

$id_invest = intval($_GET['id']);
$nouveau_statut = $_GET['statut']; // 'validé' ou 'refusé'
$id_projet = intval($_GET['id_projet']);

$stmt = $bdd->prepare("UPDATE investissements SET statut = ? WHERE id = ?");
if($stmt->execute([$nouveau_statut, $id_invest])) {
    // Redirection vers la vérification avec un message
    header("Location: verifier_investissements.php?id_projet=$id_projet&msg=updated");
}
?>
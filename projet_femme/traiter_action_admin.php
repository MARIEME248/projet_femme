<?php
session_start();
require "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès refusé");
}

$id_investir = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = $_GET['action'];

if ($id_investir > 0) {
    if ($action === 'approuver') {
        $nouveau_statut = 'valide';
    } elseif ($action === 'rejeter') {
        $nouveau_statut = 'rejete';
    } else {
        die("Action invalide");
    }

    $sql = "UPDATE investir SET statut_vir = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nouveau_statut, $id_investir);

    if ($stmt->execute()) {
        header("Location: admin_validation_investissements.php?msg=success");
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}
?>
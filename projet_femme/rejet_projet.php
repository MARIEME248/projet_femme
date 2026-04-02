<?php
session_start();
$bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");

if (isset($_SESSION['admin_id']) && $_SESSION['role'] === 'admin' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $req = $bdd->prepare("UPDATE projets SET statut = 'Rejete' WHERE id = ?");
    $req->execute([$id]);
}
header("Location: gestion_projets.php");
exit();
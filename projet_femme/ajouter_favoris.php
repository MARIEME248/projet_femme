<?php
session_start();
$bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");

if(!isset($_SESSION['investisseur_id'])) exit;

$id_p = intval($_GET['id']);
$id_i = $_SESSION['investisseur_id'];

// Vérifier si déjà en favori
$check = $bdd->prepare("SELECT id FROM favoris WHERE investisseur_id = ? AND projet_id = ?");
$check->execute([$id_i, $id_p]);

if($f = $check->fetch()) {
    $bdd->prepare("DELETE FROM favoris WHERE id = ?")->execute([$f['id']]);
} else {
    $bdd->prepare("INSERT INTO favoris (investisseur_id, projet_id) VALUES (?, ?)")->execute([$id_i, $id_p]);
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
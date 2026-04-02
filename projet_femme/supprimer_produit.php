<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){

$id = intval($_GET['id']);

// vérifier que le produit appartient à l'utilisatrice
$sql = "SELECT * FROM produits WHERE id = $id AND entrepreneure_id = $user_id";
$res = $conn->query($sql);

if($res && $res->num_rows > 0){

$produit = $res->fetch_assoc();

// supprimer image
if(!empty($produit['photo'])){
$file = "uploads/".$produit['photo'];
if(file_exists($file)){
unlink($file);
}
}

// supprimer produit
$conn->query("DELETE FROM produits WHERE id = $id");

}

}

header("Location: dashboard_entrepreneure.php");
exit();
?>
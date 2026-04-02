<?php
session_start();
require "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: connexion.php");
exit();
}

$id = intval($_POST['id']);

$nom = htmlspecialchars($_POST['nom']);
$prix = htmlspecialchars($_POST['prix']);
$description = htmlspecialchars($_POST['description']);

if(!empty($_FILES['photo']['name'])){

$photo = time()."_".$_FILES['photo']['name'];
move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".$photo);

$sql = "UPDATE produits 
SET nom='$nom', prix='$prix', description='$description', photo='$photo'
WHERE id=$id";

}else{

$sql = "UPDATE produits 
SET nom='$nom', prix='$prix', description='$description'
WHERE id=$id";

}

$conn->query($sql);

header("Location: dashboard_entrepreneure.php");
exit();
?>
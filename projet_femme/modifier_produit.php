<?php
session_start();
require "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: connexion.php");
exit();
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM produits WHERE id=$id";
$res = $conn->query($sql);
$produit = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

<title>Modifier produit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="card p-4 shadow">

<h3>Modifier produit</h3>

<form action="update_produit.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $produit['id'] ?>">

<div class="mb-3">
<label>Nom du produit</label>
<input type="text" name="nom" class="form-control"
value="<?= htmlspecialchars($produit['nom']) ?>" required>
</div>

<div class="mb-3">
<label>Prix</label>
<input type="text" name="prix" class="form-control"
value="<?= htmlspecialchars($produit['prix']) ?>">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"><?= htmlspecialchars($produit['description']) ?></textarea>
</div>

<div class="mb-3">
<label>Nouvelle image (optionnel)</label>
<input type="file" name="photo" class="form-control">
</div>

<button class="btn btn-success">Mettre à jour</button>

<a href="dashboard_entrepreneure.php" class="btn btn-secondary">Retour</a>

</form>

</div>

</div>

</body>
</html>
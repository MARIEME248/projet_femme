<?php
session_start();
require "config.php";

// Récupération de tous les produits avec le nom de l'entrepreneure
// On utilise une jointure pour savoir qui vend quoi
$sql = "SELECT p.*, e.nom as nom_entrepreneure 
        FROM produits p 
        JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        ORDER BY p.date_publication DESC";
$resultat = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique Artisanale | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --ivory-green: #319224; --ivory-orange: #FF8200; }
        body { background-color: #f4f7f6; }
        .product-card { border: none; border-radius: 15px; transition: transform 0.3s; overflow: hidden; height: 100%; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .product-img { height: 200px; object-fit: cover; }
        .price-badge { background-color: var(--ivory-orange); color: white; padding: 5px 15px; border-radius: 50px; font-weight: bold; }
        .btn-contact { background-color: var(--ivory-green); color: white; border-radius: 50px; }
        .btn-contact:hover { background-color: #007d4c; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shop me-2"></i> IVOIRE FÉMININ</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Retour à l'accueil</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Nos Produits Locaux</h1>
        <p class="text-muted">Soutenez l'autonomisation des femmes en achetant leurs créations.</p>
    </div>

   
            <div class="row g-4">

<?php
if($resultat && $resultat->num_rows > 0){

    while($produit = $resultat->fetch_assoc()){
?>

<div class="col-md-4 col-lg-3 mb-4">

<div class="card product-card shadow-sm h-100">

<img src="uploads/<?php echo htmlspecialchars($produit['photo']); ?>"
class="card-img-top product-img"
onerror="this.src='https://via.placeholder.com/300x200?text=Produit'">

<div class="card-body d-flex flex-column">

<h5 class="card-title fw-bold">
<?php echo htmlspecialchars($produit['nom']); ?>
</h5>

<p class="small text-muted mb-3 text-truncate">
<?php echo htmlspecialchars($produit['description']); ?>
</p>

<div class="mt-auto">

<div class="mb-2">

<span class="badge bg-success py-2 px-3">
<?php echo htmlspecialchars($produit['prix']); ?>
</span>

</div>

<small class="text-muted d-block mb-3">
<i class="bi bi-person"></i>
par <?php echo htmlspecialchars($produit['nom_entrepreneure']); ?>
</small>

<a href="produit_detail.php?id=<?php echo $produit['id']; ?>"
class="btn btn-success w-100">
Commander
</a>

</div>

</div>

</div>

</div>

<?php
    }

}else{
?>

<div class="col-12 text-center py-5">

<i class="bi bi-basket fs-1 text-muted"></i>

<p class="mt-3">Aucun produit n'est disponible pour le moment.</p>

</div>

<?php
}
?>

</div>



</body>
</html>
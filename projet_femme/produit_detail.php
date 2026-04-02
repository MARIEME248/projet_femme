<?php
session_start();
require "config.php"; 

// 1. HARMONISATION DE LA CONNEXION (indispensable si config.php utilise $conn ou $bdd)
if (!isset($conn) && isset($bdd)) { $conn = $bdd; }
if (!isset($bdd) && isset($conn)) { $bdd = $conn; }

// 2. RÉCUPÉRATION DE L'ID DEPUIS L'URL
$id_produit = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_produit <= 0) {
    die("Erreur : ID de produit invalide. <a href='boutique.php'>Retour à la boutique</a>");
}

// 3. REQUÊTE SQL (Jointure pour avoir le téléphone de la vendeuse)
$sql = "SELECT p.*, e.nom as nom_boutique, e.telephone 
        FROM produits p 
        JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        WHERE p.id = $id_produit";

$resultat = $conn->query($sql);
$produit = $resultat->fetch_assoc();

// Si le produit n'existe pas dans la base
if (!$produit) {
    die("Produit non trouvé dans la base de données. <a href='boutique.php'>Retour</a>");
}

// Préparation du numéro pour WhatsApp (enlever les espaces)
$tel_propre = str_replace(' ', '', $produit['telephone']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produit['nom']) ?> | Détails</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .product-img-detail { width: 100%; max-height: 500px; object-fit: cover; border-radius: 20px; }
        .contact-box { background: #f8f9fa; border-left: 5px solid #198754; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <a href="boutique.php" class="btn btn-outline-dark mb-4 shadow-sm">
        <i class="bi bi-arrow-left"></i> Retour à la boutique
    </a>

    <div class="row g-5">
        <div class="col-md-6">
            <img src="uploads/<?= htmlspecialchars($produit['photo']) ?>" 
                 class="product-img-detail shadow" 
                 onerror="this.src='https://via.placeholder.com/500x500?text=Image+Indisponible'">
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                <h1 class="fw-bold mb-2"><?= htmlspecialchars($produit['nom']) ?></h1>
                <p class="text-muted mb-4">Par : <strong><?= htmlspecialchars($produit['nom_boutique']) ?></strong></p>
                
                <h2 class="text-success fw-bold mb-4"><?= number_format($produit['prix'], 0, ',', ' ') ?> FCFA</h2>
                
                <h5 class="fw-bold">Description du produit :</h5>
                <p class="text-secondary mb-5"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>

                <div class="contact-box">
                    <h5 class="fw-bold mb-3"><i class="bi bi-cart-check-fill text-success"></i> Commander maintenant</h5>
                    <p class="small text-muted mb-3">Contactez la vendeuse directement pour conclure la vente :</p>
                    
                    <div class="d-grid gap-2">
                        <a href="tel:<?= $produit['telephone'] ?>" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-telephone-outbound me-2"></i> Appeler : <?= $produit['telephone'] ?>
                        </a>
                        
                        <a href="https://wa.me/225<?= $tel_propre ?>?text=Bonjour, je souhaite commander votre produit : <?= urlencode($produit['nom']) ?>" 
                           target="_blank" 
                           class="btn btn-success btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-whatsapp me-2"></i> Commander sur WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
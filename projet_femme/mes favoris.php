<?php
session_start();
$bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");

$id_i = $_SESSION['investisseur_id'];
$favs = $bdd->query("SELECT p.* FROM favoris f JOIN projets p ON f.projet_id = p.id WHERE f.investisseur_id = $id_i")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Favoris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light p-5">
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold"><i class="bi bi-heart-fill text-danger me-2"></i>Mes Coups de Cœur</h2>
        <a href="dashboard_investisseur.php" class="btn btn-dark">Retour Dashboard</a>
    </div>

    <div class="row g-4">
        <?php foreach($favs as $p): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 rounded-4">
                <h5 class="fw-bold"><?= $p['titre_projet'] ?></h5>
                <p class="text-muted small"><?= substr($p['description'], 0, 80) ?>...</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success"><?= number_format($p['montant_besoin'], 0, ',', ' ') ?> FCFA</span>
                    <a href="ajouter_favoris.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-heart-fill"></i></a>
                </div>
                <a href="details_projet.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm mt-3 w-100">Voir le dossier</a>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($favs)) echo "<p class='text-center py-5'>Vous n'avez pas encore de favoris.</p>"; ?>
    </div>
</div>
</body>
</html>
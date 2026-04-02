<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php"; 

// Sécurité : Seuls les investisseurs accèdent à cette vue détaillée
if (!isset($_SESSION['role']) || trim(strtolower($_SESSION['role'])) !== 'investisseur') {
    header("Location: login.php"); 
    exit();
}

/** * REQUÊTE SQL OPTIMISÉE :
 * 1. On calcule la somme des investissements ACCEPTÉS pour chaque projet.
 * 2. On filtre avec HAVING pour ne garder que ceux où le total est inférieur au coût.
 * 3. On s'assure que le projet est bien 'Approuve'.
 */
$sql = "SELECT p.*, 
        IFNULL((SELECT SUM(montant) FROM investissements WHERE id_projet = p.id AND statut_offre = 'accepte'), 0) as total_recolte
        FROM projets p
        WHERE p.statut = 'Approuve'
        HAVING total_recolte < p.cout_projet
        ORDER BY p.id DESC"; 

$result = $conn->query($sql);

if (!$result) {
    die("Erreur SQL : " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Portefeuille Projets | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
    /* Force toutes les colonnes de la même ligne à avoir la même hauteur */
    .row.g-4 {
        display: flex;
        flex-wrap: wrap;
    }

    .card-invest {
        display: flex;
        flex-direction: column;
        height: 100%; /* Remplit toute la hauteur de la colonne */
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* Taille fixe pour l'image */
    .img-wrapper {
        height: 220px;
        width: 100%;
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Empêche l'image d'être écrasée */
    }

    .card-body {
        display: flex;
        flex-direction: column;
        flex-grow: 1; /* Permet au corps de prendre l'espace restant */
        padding: 20px;
    }

    /* Limite le titre à 2 lignes maximum */
    .project-title {
        height: 3em; 
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* Pousse le bouton vers le bas pour qu'ils soient tous alignés */
    .mt-auto-btn {
        margin-top: auto;
    }
</style>
</head>
<body>

<div class="container py-4">
    <div class="mb-3">
        <a href="dashboard_investisseur.php" class="btn btn-light btn-sm border shadow-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-2"></i>Retour au tableau de bord
        </a>
    </div>

    <div class="bg-white p-4 rounded-4 shadow-sm mb-5 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-briefcase-fill text-warning me-2"></i>Portefeuille Projets</h2>
            <p class="text-muted mb-0 small">Analysez l'ensemble des opportunités du réseau.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-dark mb-1">Mode Investisseur</span>
            <div class="small text-muted">Connecté : <strong><?= htmlspecialchars($_SESSION['nom'] ?? 'traore maria') ?></strong></div>
        </div>
    </div>

    <div class="row g-4">
    <?php while($p = $result->fetch_assoc()): ?>
    <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
        <div class="card card-invest">
            <div class="img-wrapper">
                <?php $img = !empty($p['photo']) ? "uploads/".$p['photo'] : "uploads/default.jpg"; ?>
                <img src="<?= $img ?>" alt="Projet">
            </div>
            
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="project-title text-dark"><?= htmlspecialchars($p['titre']) ?></h5>
                    <span class="badge bg-success-subtle text-success small"><?= $p['statut'] ?></span>
                </div>
                
                <div class="mb-3">
                    <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-2">
                        <i class="bi bi-cash-stack"></i> <?= number_format($p['cout_projet'], 0, ',', ' ') ?> FCFA
                    </span>
                </div>
                
                <p class="text-muted small">
                    <i class="bi bi-geo-alt-fill text-danger"></i> <?= $p['ville'] ?? 'Non précisée' ?>
                </p>

                <div class="mt-auto-btn">
                    <a href="details_projet.php?id=<?= $p['id'] ?>" class="btn btn-warning w-100 text-white fw-bold py-2 rounded-pill">
                        <i class="bi bi-eye me-2"></i>Étudier le dossier
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
</div>

</body>
</html>
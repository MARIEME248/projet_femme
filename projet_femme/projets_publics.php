<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php";

// 1. DÉFINITION DE LA VARIABLE $is_admin (Correction du bug)
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// 2. Requête filtrée pour ne voir que les projets validés
$sql = "SELECT * FROM projets WHERE statut = 'Approuve' ORDER BY date_creation DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets des Entrepreneures | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --green-ci: #009E60; --dark-blue: #1a2a6c; }
        body { background-color: #f8faf9; font-family: 'Segoe UI', sans-serif; }
        .project-card { border: none; border-radius: 25px; background: white; transition: 0.3s; height: 100%; }
        .project-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .img-wrapper { height: 200px; overflow: hidden; border-radius: 20px 20px 0 0; }
        .img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .price-box { background: #f1f3f2; padding: 12px; border-radius: 15px; margin: 15px 0; min-height: 65px; display: flex; flex-direction: column; justify-content: center; }
        .btn-main { background: var(--green-ci); color: white; border-radius: 50px; padding: 12px; font-weight: 600; text-decoration: none; display: block; text-align: center; border: none; }
        .btn-admin { background: var(--dark-blue); }
        .desc-text { height: 45px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <?php if ($is_admin): ?>
        <div class="alert alert-info border-0 shadow-sm rounded-pill text-center mb-5">
            <i class="bi bi-shield-check me-2"></i> <strong>Mode Administrateur :</strong> Vous avez accès aux budgets et aux dossiers complets.
        </div>
    <?php endif; ?>

    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--dark-blue);">Projets des Entrepreneures</h2>
        <p class="text-muted">Découvrez les opportunités d'investissement</p>
    </div>

    <div class="row g-4">
        <?php while($p = $result->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4">
            <div class="project-card shadow-sm p-3 d-flex flex-column">
                <div class="img-wrapper mb-3">
                    <img src="uploads/<?= htmlspecialchars($p['photo'] ?: 'default.jpg') ?>" alt="Projet">
                </div>

                <div class="text-center px-2 flex-grow-1">
                    <h5 class="fw-bold mb-2 text-dark" style="min-height: 48px;">
                        <?= htmlspecialchars($p['titre']) ?>
                    </h5>
                    
                    <p class="text-muted desc-text mb-3">
                        <?= htmlspecialchars($p['description']) ?>
                    </p>
                    
                    <div class="price-box">
                        <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.65rem;">Budget Requis</small>
                        <?php if ($is_admin): ?>
                            <span class="text-success fw-bold fs-5">
                                <?= number_format($p['cout_projet'], 0, ',', ' ') ?> FCFA
                            </span>
                        <?php else: ?>
                            <span class="text-muted fw-bold">
                                <i class="bi bi-lock-fill text-success me-1"></i> Connectez-vous pour voir
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($is_admin): ?>
                        <a href="projet_detail.php?id=<?= $p['id'] ?>" class="btn-main btn-admin">
                            <i class="bi bi-folder-check me-2"></i>Gérer le projet
                        </a>
                    <?php else: ?>
                        <a href="inscription_investisseur.php" class="btn-main">
                            <i class="bi bi-person-plus-fill me-2"></i>S'inscrire pour lire la suite
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
<?php
session_start();
require "config.php";

// Vérification Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: login.php"); 
    exit(); 
}

// On récupère les projets en attente avec les infos de l'entrepreneure
$sql = "SELECT p.*, e.nom, e.prenom, e.email FROM projets p 
        JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        WHERE p.statut = 'En attente' ORDER BY p.id DESC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des Projets | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --green-ci: #009E60; --dark-blue: #1a2a6c; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-project { border: none; border-radius: 15px; transition: transform 0.2s; }
        .card-project:hover { transform: translateY(-5px); }
        .btn-validate { background-color: var(--green-ci); color: white; border: none; }
        .btn-validate:hover { background-color: #007a4a; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1">🛡️ Validation des Projets</h2>
            <p class="text-muted">Examinez les nouvelles soumissions des entrepreneures.</p>
        </div>
        <a href="admin.php" class="btn btn-outline-secondary rounded-pill shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Retour Dashboard
        </a>
    </div>
    
    <?php if($res && $res->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($p = $res->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-project shadow-sm h-100 p-3">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-warning-subtle text-warning px-3 rounded-pill border border-warning-subtle">En attente</span>
                            <div class="text-end">
                                <small class="fw-bold d-block text-dark"><?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?></small>
                                <small class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($p['email']) ?></small>
                            </div>
                        </div>

                        <h5 class="fw-bold text-dark mb-2 text-truncate"><?= htmlspecialchars($p['titre']) ?></h5>
                        <p class="text-muted small mb-3" style="height: 4.5em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
                            <?= htmlspecialchars($p['description']) ?>
                        </p>
                        
                        <div class="bg-light rounded-3 p-2 mb-3 d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Budget :</span>
                            <span class="fw-bold text-success"><?= number_format($p['cout_projet'], 0, ',', ' ') ?> FCFA</span>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="projet_detail.php?id=<?= $p['id'] ?>" class="btn btn-dark flex-grow-1 rounded-pill">
                                <i class="bi bi-eye me-1"></i> Examiner
                            </a>
                            <a href="action_projet.php?id=<?= $p['id'] ?>&action=valider" class="btn btn-validate rounded-circle shadow-sm" title="Approuver">
                                <i class="bi bi-check-lg"></i>
                            </a>
                            <a href="action_projet.php?id=<?= $p['id'] ?>&action=rejeter" class="btn btn-outline-danger rounded-circle shadow-sm" title="Rejeter">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-3 display-1 text-muted"><i class="bi bi-clipboard-check"></i></div>
            <h4 class="text-muted">Tout est à jour !</h4>
            <p class="text-muted">Aucun projet en attente de vérification.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
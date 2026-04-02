<?php
session_start();

// 1. SÉCURITÉ (Harmonisée avec ton système)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header('Location: connexion.php'); 
    exit(); 
}

// 2. CONNEXION BDD (PDO)
$host = 'localhost'; $dbname = 'projet_femme'; $user = 'root'; $pass = '';
try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// 3. LOGIQUE DE VALIDATION (Approuver / Rejeter)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // On utilise 'Approuve' pour correspondre à tes tests de connexion
    $nouveau_statut = ($_GET['action'] == 'approuver') ? 'Approuve' : 'Rejete';
    
    $stmt = $bdd->prepare("UPDATE projets SET statut = ? WHERE id = ?");
    $stmt->execute([$nouveau_statut, $id]);
    
    header("Location: gestion_projets.php?msg=Statut mis à jour");
    exit();
}

// 4. RÉCUPÉRATION DES PROJETS
$sql = "SELECT p.*, e.nom as nom_entre FROM projets p 
        LEFT JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        ORDER BY p.id DESC";
$projets = $bdd->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Projets | Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f1f5f9; }
        .card-project { border: none; border-radius: 15px; transition: transform 0.2s; }
        .card-project:hover { transform: translateY(-5px); }
        .badge-status { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .btn-action { border-radius: 8px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-0">Gestion des Projets</h2>
            <p class="text-muted">Examinez et validez les demandes d'investissement</p>
        </div>
        <a href="admin.php" class="btn btn-outline-primary shadow-sm"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>

    <div class="row">
        <?php if(count($projets) > 0): ?>
            <?php foreach($projets as $p): ?>
            <div class="col-md-4 mb-4">
                <div class="card card-project shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <?php 
                                $status = strtolower($p['statut'] ?? 'en attente');
                                $badgeColor = ($status == 'approuve') ? 'bg-success' : (($status == 'rejete') ? 'bg-danger' : 'bg-warning text-dark');
                            ?>
                            <span class="badge badge-status <?= $badgeColor ?>"><?= htmlspecialchars($p['statut'] ?? 'En attente') ?></span>
                            <span class="text-muted small">ID: #<?= $p['id'] ?></span>
                        </div>

                        <h5 class="fw-bold text-truncate"><?= htmlspecialchars($p['titre'] ?? 'Projet sans titre') ?></h5>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-person me-1"></i> <?= htmlspecialchars($p['nom_entre'] ?? 'Entrepreneure inconnue') ?>
                        </p>
                        
                        <div class="p-3 bg-light rounded mb-3">
                            <div class="small text-muted mb-1">Budget requis :</div>
                            <div class="h5 fw-bold text-primary mb-0">
                                <?= number_format($p['cout_projet'] ?? 0, 0, ',', ' '); ?> <small>FCFA</small>
                            </div>
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <a href="details_projet.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary flex-grow-1">Détails</a>
                            
                            <?php if($status !== 'approuve'): ?>
                                <a href="gestion_projets.php?action=approuver&id=<?= $p['id'] ?>" 
                                   class="btn btn-sm btn-success btn-action" title="Approuver">
                                    <i class="bi bi-check-lg"></i>
                                </a>
                            <?php endif; ?>

                            <?php if($status !== 'rejete'): ?>
                                <a href="gestion_projets.php?action=rejeter&id=<?= $p['id'] ?>" 
                                   class="btn btn-sm btn-danger btn-action" title="Rejeter">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="mt-3 text-muted">Aucun projet n'a été soumis pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
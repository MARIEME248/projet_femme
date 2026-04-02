<?php
session_start();
$bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");

// 1. SÉCURITÉ : Seuls les investisseurs validés peuvent voir le catalogue
if (!isset($_SESSION['investisseur_id']) || $_SESSION['statut'] !== 'Valide') {
    header('Location: connexion.php');
    exit();
}

// 2. FILTRES
$secteur_filtre = isset($_GET['secteur']) ? $_GET['secteur'] : '';
$sql = "SELECT p.*, e.nom as porteuse FROM projets p 
        JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        WHERE p.statut = 'Approuve'";

if ($secteur_filtre != '') {
    $sql .= " AND p.secteur_activite = " . $bdd->quote($secteur_filtre);
}

$sql .= " ORDER BY p.date_soumission DESC";
$projets = $bdd->query($sql)->fetchAll();

// Liste des secteurs pour le filtre
$secteurs = $bdd->query("SELECT DISTINCT secteur_activite FROM projets WHERE statut = 'Approuve'")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue des Projets | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .project-card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: white; }
        .project-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .secteur-badge { position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.9); padding: 5px 15px; border-radius: 50px; font-size: 0.8rem; font-weight: bold; color: #009E60; }
        .btn-invest { background-color: #009E60; color: white; border-radius: 10px; }
        .btn-invest:hover { background-color: #007d4c; color: white; }
    </style>
</head>
<body class="bg-light p-4">

<div class="container">
    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold">Opportunités d'Investissement</h1>
            <p class="text-muted">Découvrez les projets portés par les femmes entrepreneures de Côte d'Ivoire.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <form class="d-flex gap-2 justify-content-md-end">
                <select name="secteur" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="">Tous les secteurs</option>
                    <?php foreach($secteurs as $s): ?>
                        <option value="<?= $s ?>" <?= $secteur_filtre == $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach($projets as $p): ?>
        <div class="col-md-4">
            <div class="project-card shadow-sm h-100 position-relative p-4">
                <span class="secteur-badge shadow-sm"><?= $p['secteur_activite'] ?></span>
                
                <div class="mb-3 mt-2">
                    <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($p['titre_projet']) ?></h5>
                    <small class="text-muted">Par <?= htmlspecialchars($p['porteuse']) ?></small>
                </div>

                <p class="text-muted small mb-4">
                    <?= substr(htmlspecialchars($p['description']), 0, 120) ?>...
                </p>

                <div class="bg-light p-3 rounded-3 mb-4">
                    <small class="text-muted d-block">Besoin de financement</small>
                    <span class="h5 fw-bold text-success"><?= number_format($p['montant_besoin'], 0, ',', ' ') ?> FCFA</span>
                </div>

                <div class="d-grid">
                    <a href="details_projet.php?id=<?= $p['id'] ?>" class="btn btn-invest">
                        <i class="bi bi-eye me-2"></i> Examiner le projet
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($projets)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search fs-1 text-muted"></i>
                <p class="mt-3 text-muted">Aucun projet ne correspond à vos critères pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
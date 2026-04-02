<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php"; 

$id_pro = isset($_GET['id']) ? intval($_GET['id']) : 0;

$is_logged = isset($_SESSION['user_id']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// 1. Récupération des infos du projet et de l'entrepreneure
$sql = "SELECT p.*, e.nom, e.prenom 
        FROM projets p 
        INNER JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        WHERE p.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pro);
$stmt->execute();
$projet = $stmt->get_result()->fetch_assoc();

if (!$projet) { die("Projet introuvable."); }

// --- INITIALISATION DES VARIABLES ET LISTES ---
$etapes_liste = [
    1 => "Analyse du dossier", 
    2 => "Vérification approfondie", 
    3 => "Recherche d'investisseurs", 
    4 => "Financement accordé", 
    5 => "Suivi d'activity"
];

// Calcul du montant récolté (Essentiel pour l'automatisation)
$sql_sum = "SELECT SUM(montant) as total FROM investissements WHERE id_projet = ? AND statut_offre = 'accepte'";
$stmt_sum = $conn->prepare($sql_sum);
$stmt_sum->bind_param("i", $id_pro);
$stmt_sum->execute();
$total_recolte = $stmt_sum->get_result()->fetch_assoc()['total'] ?? 0;

$budget = intval($projet['cout_projet']);
$etape_actuelle = $projet['etape_suivi'];
$statut_projet = $projet['statut'];

// 2. LOGIQUE D'AUTOMATISATION 
$nouvelle_etape = $etape_actuelle; 

// RÈGLE 1 : Si le projet est approuvé par le ministère -> Recherche d'investisseurs
if (($statut_projet === 'Approuve' || $statut_projet === 'valide') && $etape_actuelle == "Analyse du dossier") {
    $nouvelle_etape = "Recherche d'investisseurs";
}

// RÈGLE 2 : Si le budget est récolté à 100% -> Financement accordé
if ($total_recolte >= $budget && $budget > 0 && $etape_actuelle != "Financement accordé" && $etape_actuelle != "Suivi d'activity") {
    $nouvelle_etape = "Financement accordé";
}

// MISE À JOUR AUTOMATIQUE DANS LA BASE DE DONNÉES SI CHANGEMENT
if ($nouvelle_etape !== $etape_actuelle) {
    $update_sql = "UPDATE projets SET etape_suivi = ? WHERE id = ?";
    $upd_stmt = $conn->prepare($update_sql);
    $upd_stmt->bind_param("si", $nouvelle_etape, $id_pro);
    $upd_stmt->execute();
    $projet['etape_suivi'] = $nouvelle_etape; 
}

// Recalcul de l'index pour la barre de progression (pour l'affichage des points verts)
$niveau_auto = array_search($projet['etape_suivi'], $etapes_liste) ?: 1;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($projet['titre']) ?> | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --green-ci: #009E60; --dark-blue: #1a2a6c; --soft-bg: #f8f9fa; }
        body { background-color: var(--soft-bg); font-family: 'Inter', sans-serif; }
        
        .project-header { 
            background: linear-gradient(135deg, var(--green-ci), #117a4d); 
            color: white; padding: 1.5rem 0; border-bottom: 4px solid #ffce00; 
        }
        
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        .price-locked {
            background: #e9ecef; color: #6c757d; padding: 15px;
            border-radius: 12px; font-weight: 600; border: 2px dashed #dee2e6;
        }

        .btn-premium {
            background-color: var(--green-ci); color: white; border-radius: 50px;
            padding: 10px 25px; font-weight: 700; border: none; transition: 0.3s;
        }
        .btn-premium:hover { background-color: var(--dark-blue); color: white; transform: translateY(-2px); }
        
        .section-title { color: var(--dark-blue); font-weight: 800; position: relative; padding-bottom: 8px; font-size: 1.25rem; }
        .section-title::after { content: ''; position: absolute; bottom: 0; left: 0; width: 40px; height: 3px; background: var(--green-ci); }

        /* Style de la barre de progression */
        .step-wrapper { display: flex; justify-content: space-between; position: relative; margin-bottom: 30px; }
        .step-wrapper::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 3px; background: #dee2e6; z-index: 1; }
        .step-item { position: relative; z-index: 2; text-align: center; flex: 1; }
        .step-dot { width: 30px; height: 30px; background: white; border: 3px solid #dee2e6; border-radius: 50%; margin: 0 auto 8px; transition: 0.3s; }
        .step-item.active .step-dot { border-color: var(--green-ci); background: var(--green-ci); }
        .step-item.active .step-text { color: var(--green-ci); font-weight: bold; }
        .step-text { font-size: 0.65rem; color: #6c757d; text-transform: uppercase; }
    </style>
</head>
<body>

<header class="project-header mb-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="projets_publics.php" class="text-white opacity-75 text-decoration-none">Projets</a></li>
                        <li class="breadcrumb-item active text-white fw-bold"><?= htmlspecialchars($projet['secteur']) ?></li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0 h3"><?= htmlspecialchars($projet['titre']) ?></h2>
                <p class="mb-0 opacity-90 small">Par <strong><?= htmlspecialchars($projet['nom'] . ' ' . $projet['prenom']) ?></strong></p>
            </div>
            <div class="col-md-4 text-md-end d-none d-md-block">
                <?php if ($niveau_auto >= 3): ?>
                    <span class="badge bg-white text-success p-2 px-3 shadow-sm">
                        <i class="bi bi-patch-check-fill me-1"></i> Projet Vérifié
                    </span>
                <?php else: ?>
                    <span class="badge bg-white text-warning p-2 px-3 shadow-sm">
                        <i class="bi bi-hourglass-split me-1"></i> <?= htmlspecialchars($statut_projet) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<div class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-custom p-4 mb-4">
                <h3 class="section-title mb-4">Progression du projet</h3>
                
                <div class="step-wrapper">
                    <?php foreach ($etapes_liste as $index => $nom_etape): ?>
                    <div class="step-item <?= ($index <= $niveau_auto) ? 'active' : '' ?>">
                        <div class="step-dot"></div>
                        <div class="step-text"><?= $nom_etape ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <h3 class="section-title mb-3">À propos de ce projet</h3>
                <div class="text-muted" style="font-size: 1rem; line-height: 1.6;">
                    <?= nl2br(htmlspecialchars($projet['description'])) ?>
                </div>
            </div>

            <?php if ($is_admin): ?>
                <div class="card card-custom p-4 border-start border-4 border-info bg-light">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-shield-lock-fill me-2 text-info"></i>Administration</h5>
                    <form action="update_suivi.php" method="POST" class="row g-2 align-items-center">
                        <input type="hidden" name="id_projet" value="<?= $projet['id'] ?>">
                        <div class="col-md-8">
                            <select name="nouvelle_etape" class="form-select form-select-sm rounded-pill">
                                <?php foreach($etapes_liste as $e): ?>
                                    <option value="<?= $e ?>" <?= ($e == $projet['etape_suivi']) ? 'selected' : '' ?>><?= $e ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-dark btn-sm w-100 rounded-pill">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card card-custom p-4 sticky-top" style="top: 20px;">
                <div class="text-center">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 small">Objectif de financement</h6>
                    <div class="mb-4">
                        <?php if ($is_logged || $is_admin): ?>
                            <div class="h3 fw-bold text-success">
                                <?= number_format($budget, 0, ',', ' ') ?> <small class="fs-6">FCFA</small>
                            </div>
                            
                            <div class="progress mt-3" style="height: 10px; border-radius: 10px;">
                                <?php $pourcentage = ($budget > 0) ? min(($total_recolte / $budget) * 100, 100) : 0; ?>
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= $pourcentage ?>%;"></div>
                            </div>
                            <p class="small text-muted mt-2"><?= round($pourcentage) ?>% du budget déjà sécurisé</p>
                            
                        <?php else: ?>
                            <div class="price-locked">
                                <i class="bi bi-lock-fill me-2"></i> CONNECTEZ-VOUS
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!$is_logged && !$is_admin): ?>
                        <a href="inscription_investisseur.php" class="btn btn-premium w-100 shadow-sm">DEVENIR INVESTISSEUR</a>
                    <?php elseif ($is_logged && !$is_admin): ?>
                        <a href="negociation.php?id=<?= $id_pro ?>" class="btn btn-premium w-100 shadow-sm">FAIRE UNE OFFRE</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="py-3 text-center text-muted border-top bg-white">
    <small>© 2026 <strong>Ivoire Féminin</strong> - Ministère de la Femme, de la Famille et de l'Enfant.</small>
</footer>

</body>
</html>
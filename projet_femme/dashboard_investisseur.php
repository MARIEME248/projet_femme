<?php
session_start();
require "config.php";

// 1. SÉCURITÉ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'investisseur') {
    header("Location: connexion.php");
    exit;
}

$id_inv_auth = (int) $_SESSION['user_id'];

/* =========================
   RÉCUPÉRATION UTILISATEUR
========================= */
$stmt_user = $conn->prepare("SELECT nom_complet, photo_profil FROM investisseurs WHERE id = ?");
$stmt_user->bind_param("i", $id_inv_auth);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

if (!$user) {
    session_destroy();
    header("Location: connexion.php");
    exit;
}

$nom_complet = htmlspecialchars($user['nom_complet']);
$photo_path = !empty($user['photo_profil'])
    ? "uploads/" . htmlspecialchars($user['photo_profil'])
    : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

/* =========================
   STATISTIQUES GÉNÉRALES
========================= */
$stmt_stats = $conn->prepare("
    SELECT 
        COALESCE(SUM(montant),0) as total,
        COUNT(DISTINCT id_projet) as nb
    FROM investissements
    WHERE id_investisseur = ? AND statut = 'valide'
");
$stmt_stats->bind_param("i", $id_inv_auth);
$stmt_stats->execute();
$stats = $stmt_stats->get_result()->fetch_assoc();
$stmt_stats->close();

/* =========================
   STATISTIQUES DES REMBOURSEMENTS (ROI)
========================= */
$stmt_roi = $conn->prepare("
    SELECT 
        COALESCE(SUM(r.montant_rembourse), 0) as total_recu
    FROM remboursements r
    JOIN investissements i ON r.id_investissement = i.id_inv
    WHERE i.id_investisseur = ?
");
$stmt_roi->bind_param("i", $id_inv_auth);
$stmt_roi->execute();
$res_roi = $stmt_roi->get_result()->fetch_assoc();
$stmt_roi->close();

/* =========================
   HISTORIQUE DES INVESTISSEMENTS
   LOGIQUE : ARCHIVAGE AUTO SI NB_INVEST >= 3
========================= */
$stmt_hist = $conn->prepare("
    SELECT i.id_inv, i.montant, i.date_investissement, i.statut, i.preuve_url,
           p.titre AS projet_titre,
           p.photo AS projet_photo,
           e.nom AS entre_nom,
           (SELECT COUNT(*) FROM investissements WHERE id_projet = p.id AND statut = 'valide') as total_valides_projet
    FROM investissements i
    JOIN projets p ON i.id_projet = p.id
    JOIN entrepreneures e ON p.entrepreneure_id = e.id
    WHERE i.id_investisseur = ?
    HAVING total_valides_projet < 3 
    ORDER BY i.date_investissement DESC
");
$stmt_hist->bind_param("i", $id_inv_auth);
$stmt_hist->execute();
$investissements = $stmt_hist->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Investisseur | Côte d'Ivoire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { 
            --ci-green:#009E60; 
            --ci-orange:#FF8200; 
            --sidebar-dark:#121416; 
            --sidebar-hover:#1e2124;
        }
        body { background:#f4f6f9; font-family:'Inter', sans-serif; }
        
        /* SIDEBAR */
        .sidebar { 
            position:fixed; width:260px; height:100vh; 
            background:var(--sidebar-dark); color:white; z-index: 1000;
            display: flex; flex-direction: column;
        }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar img { width: 75px; height: 75px; object-fit: cover; border: 3px solid var(--ci-orange); padding: 2px; }
        .nav-container { flex-grow: 1; padding: 20px 15px; }
        .nav-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; color: #6c757d; margin: 20px 0 10px 10px; font-weight: bold; }
        .sidebar a { 
            display: flex; align-items: center; padding: 12px 15px; margin-bottom: 5px;
            border-radius: 10px; color: #adb5bd; text-decoration: none; transition: 0.3s; font-size: 0.95rem;
        }
        .sidebar a i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar a:hover { background: var(--sidebar-hover); color: white; }
        .sidebar a.active { 
            background: linear-gradient(45deg, var(--ci-orange), #ffae00); color: white; 
            box-shadow: 0 4px 15px rgba(255, 130, 0, 0.3); 
        }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); }
        .logout-btn { color: #ff6b6b !important; background: rgba(255, 107, 107, 0.1); }
        .logout-btn:hover { background: #ff6b6b !important; color: white !important; }

        /* CONTENU */
        .main-content { margin-left:260px; padding:35px; }
        .stat-card-modern { background:white; border-radius:18px; box-shadow:0 8px 25px rgba(0,0,0,0.05); border:none; }
        .icon-box { width:50px; height:50px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; }
        .bg-success-light { background:rgba(0,158,96,0.1); }
        .bg-primary-light { background:rgba(13,110,253,0.1); }
        .badge-status { font-size: 0.7rem; padding: 6px 12px; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-header">
        <div class="position-relative d-inline-block">
            <img src="<?= $photo_path ?>" class="rounded-circle mb-3" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
        </div>
        <h6 class="fw-bold mb-0 text-white"><?= $nom_complet ?></h6>
        <small class="text-warning fw-light">Investisseur Certifié</small>
    </div>

    <div class="nav-container">
        <div class="nav-label">Menu Principal</div>
        <a href="dashboard_investisseur.php" class="active"><i class="bi bi-grid-1x2"></i> Tableau de bord</a>
        <a href="projets.php"><i class="bi bi-search"></i> Explorer les projets</a>

        <div class="nav-label">Mes Finances</div>
        <a href="retours_recus.php"><i class="bi bi-arrow-down-left-circle"></i> Retours reçus</a>

        <div class="nav-label">Compte</div>
        <a href="modifier_profil_investisseur.php"><i class="bi bi-person-gear"></i> Paramètres</a>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
</nav>

<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Mon Portfolio 💰</h3>
            <p class="text-muted small">Bienvenue, voici l'état de vos investissements en cours.</p>
        </div>
        <a href="projets.php" class="btn btn-dark rounded-pill px-4 shadow-sm">+ Nouvel Investissement</a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card-modern p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold">CAPITAL ACTIF</small>
                        <h3 class="fw-bold mb-0 mt-1"><?= number_format($stats['total'],0,',',' ') ?> <small class="fs-6">F</small></h3>
                    </div>
                    <div class="icon-box bg-primary-light text-primary"><i class="bi bi-bank"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card-modern p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold">PROJETS SOUTENUS</small>
                        <h3 class="fw-bold mb-0 mt-1"><?= $stats['nb'] ?> <small class="fs-6 opacity-50">Projets</small></h3>
                    </div>
                    <div class="icon-box bg-success-light text-success"><i class="bi bi-rocket-takeoff"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card-modern p-4 bg-dark text-white shadow-lg">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50 fw-bold">GAINS RÉCUPÉRÉS</small>
                        <h3 class="fw-bold mb-0 mt-1 text-warning"><?= number_format($res_roi['total_recu'], 0, ',', ' ') ?> <small class="fs-6">F</small></h3>
                    </div>
                    <div class="icon-box" style="background:rgba(255,255,255,0.1)"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between">
            <h5 class="fw-bold mb-0">Investissements Actifs</h5>
        </div>
        <div class="table-responsive px-4 pb-4">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr class="small text-muted">
                        <th>Projet</th>
                        <th>Entrepreneure</th>
                        <th class="text-center">Montant</th>
                        <th class="text-center">Statut</th>
                        <th class="text-end">Justificatif</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($investissements->num_rows > 0): ?>
                        <?php while ($row = $investissements->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?= htmlspecialchars($row['projet_photo']) ?>" class="rounded-3 me-3" style="width:45px;height:45px;object-fit:cover;" onerror="this.src='https://via.placeholder.com/50'">
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['projet_titre']) ?></div>
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($row['date_investissement'])) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="small"><?= htmlspecialchars($row['entre_nom']) ?></td>
                            <td class="text-center fw-bold text-primary"><?= number_format($row['montant'],0,',',' ') ?> F</td>
                            <td class="text-center">
                                <?php 
                                    if(empty($row['preuve_url'])) {
                                        echo '<span class="badge bg-danger-subtle text-danger rounded-pill badge-status">Action requise</span>';
                                    } else {
                                        if($row['statut'] == 'valide') {
                                            echo '<span class="badge bg-success-subtle text-success rounded-pill badge-status"><i class="bi bi-check-circle me-1"></i> Confirmé</span>';
                                        } else {
                                            echo '<span class="badge bg-info-subtle text-info rounded-pill badge-status"><i class="bi bi-hourglass-split me-1"></i> En vérification</span>';
                                        }
                                    }
                                ?>
                            </td>
                            <td class="text-end">
                                <?php if(empty($row['preuve_url'])): ?>
                                    <button class="btn btn-sm btn-orange text-white rounded-pill px-3 shadow-sm" style="background:var(--ci-orange)" data-bs-toggle="modal" data-bs-target="#modalPreuve<?= $row['id_inv'] ?>">
                                        <i class="bi bi-upload"></i> Justifier
                                    </button>
                                <?php else: ?>
                                    <a href="<?= $row['preuve_url'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-file-earmark-check"></i> Voir</a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalPreuve<?= $row['id_inv'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="fw-bold">Preuve de transfert</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="uploade_preuve.php" method="POST" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_inv" value="<?= $row['id_inv'] ?>">
                                            <p class="small text-muted mb-3">Veuillez charger le reçu pour <strong><?= htmlspecialchars($row['projet_titre']) ?></strong>.</p>
                                            <div class="bg-light p-4 rounded-3 text-center border-dashed">
                                                <input type="file" name="preuve_file" class="form-control" accept="image/*,.pdf" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="submit" class="btn btn-orange w-100 py-2 rounded-pill text-white fw-bold shadow" style="background:var(--ci-orange)">Transmettre</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-5 small">Aucun investissement actif (ou tous les projets sont déjà financés par 3 personnes).</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
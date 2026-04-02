<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php";

// 1. SÉCURITÉ : Accès Admin uniquement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php"); 
    exit();
}

/* --- CALCULS FINANCIERS GÉNÉRAUX --- */
$sql_investi = "SELECT SUM(montant) as total FROM investissements WHERE statut = 'valide'";
$res_investi = $conn->query($sql_investi);
$total_investi = $res_investi->fetch_assoc()['total'] ?? 0;

$sql_rembourse = "SELECT SUM(montant_rembourse) as total FROM remboursements";
$res_rembourse = $conn->query($sql_rembourse);
$total_rembourse = $res_rembourse->fetch_assoc()['total'] ?? 0;

$taux_recouvrement = ($total_investi > 0) ? ($total_rembourse / $total_investi) * 100 : 0;

/* --- LOGIQUE DE VUE ET FILTRAGE DES PROJETS --- */
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';

if ($view == 'archive') {
    $filter = " WHERE statut = 'archive' ";
} else {
    $filter = " WHERE (statut != 'archive' OR statut IS NULL) ";
}
// RÉCUPÉRATION DES PROJETS AVEC CALCULS DE REMBOURSEMENT (Noms de colonnes vérifiés)
$sql_projets = "SELECT p.*, 
                (SELECT SUM(r.montant_rembourse) 
                 FROM remboursements r 
                 JOIN investissements i ON r.id_investissement = i.id_inv 
                 WHERE i.id_projet = p.id) as total_paye,
                (SELECT SUM(i2.montant + (i2.montant * i2.taux_interet / 100)) 
                 FROM investissements i2 
                 WHERE i2.id_projet = p.id AND i2.statut = 'valide') as total_du
                FROM projets p $filter ORDER BY p.id DESC";

$res = $conn->query($sql_projets);
if (!$res) {
    die("Erreur SQL : " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - VALOR'ELLES Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar: #0f172a; --green-ci: #009E60; --orange-ci: #FF8200; }
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; height: 100vh; position: fixed; background: var(--sidebar); color: white; }
        .sidebar-brand { padding: 30px 20px; font-size: 22px; font-weight: bold; color: var(--green-ci); border-bottom: 1px solid #334155; }
        .nav-link { color: #94a3b8; padding: 15px 20px; display: block; text-decoration: none; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: #1e293b; color: white; border-left: 4px solid var(--green-ci); }
        .main { margin-left: 260px; padding: 40px; }
        .stat-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid; }
        .progress { background-color: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">VALOR'ELLES.</div>
    <nav class="mt-3">
        <a href="admin.php?view=dashboard" class="nav-link <?= $view == 'dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-2"></i> TABLEAU DE BORD</a>
        <a href="projets_publics.php" class="nav-link"><i class="bi bi-rocket-takeoff me-2"></i> Projets</a>
        <a href="admin_liste_inspirantes.php" class="nav-link"><i class="bi bi-stars me-2"></i> Inspirantes</a>
        <a href="admin.php?view=archive" class="nav-link <?= $view == 'archive' ? 'active' : '' ?>"><i class="bi bi-archive me-2"></i> Archives</a>
        <a href="admin_liste_investisseurs.php" class="nav-link"><i class="bi bi-people me-2"></i> Investisseurs</a>
        <a href="admin_liste_entrepreneures.php" class="nav-link"><i class="bi bi-people me-2"></i> Entrepreneures</a>
        <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-power me-2"></i> Déconnexion</a>
    </nav>
</div>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><?= $view == 'archive' ? 'Archives (Remboursements)' : 'Dashboard Financier' ?></h2>
        <div class="d-flex gap-2">
            <a href="generer_rapport.php" class="btn btn-danger shadow-sm rounded-pill px-4" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill me-2"></i> Rapport PDF
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card border-primary">
                <small class="text-muted fw-bold">TOTAL INVESTI</small>
                <h2 class="fw-bold mt-2 text-primary"><?= number_format($total_investi, 0, '.', ' ') ?> F</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-success">
                <small class="text-muted fw-bold">TOTAL REMBOURSÉ</small>
                <h2 class="fw-bold mt-2 text-success"><?= number_format($total_rembourse, 0, '.', ' ') ?> F</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-warning">
                <small class="text-muted fw-bold">TAUX DE RECOUVREMENT</small>
                <h2 class="fw-bold mt-2 text-warning"><?= round($taux_recouvrement, 1) ?>%</h2>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 rounded-4 shadow-sm">
        <h5 class="fw-bold mb-4">Liste des Projets <?= $view == 'archive' ? '(Archivés)' : '(Actifs)' ?></h5>
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Projet</th>
                    <th><?= $view == 'archive' ? 'Remboursement' : 'Financement' ?></th>
                    <th class="text-center">Doc</th> 
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if($res->num_rows > 0): ?>
                <?php while($row = $res->fetch_assoc()): ?>
                <?php 
                    if ($view == 'archive') {
                        // LOGIQUE ARCHIVE : Progression du remboursement
                        $total_du = $row['total_du'] ?? 1; // Éviter division par 0
                        $total_paye = $row['total_paye'] ?? 0;
                        $pourcentage = ($total_paye / $total_du) * 100;
                        $label_montant = number_format($total_paye, 0, ',', ' ') . " F payés";
                        $label_obj = "Dû total: " . number_format($total_du, 0, ',', ' ') . " F";
                        $bar_color = ($pourcentage >= 100) ? 'bg-success' : 'bg-info';
                    } else {
                        // LOGIQUE DASHBOARD : Progression de la levée de fonds
                        $pourcentage = ($row['cout_projet'] > 0) ? ($row['fonds_recoltes'] / $row['cout_projet'] * 100) : 0;
                        $label_montant = number_format($row['fonds_recoltes'], 0, ',', ' ') . " F";
                        $label_obj = "Objectif: " . number_format($row['cout_projet'], 0, ',', ' ') . " F";
                        $bar_color = ($pourcentage >= 100) ? 'bg-success' : 'bg-primary';
                    }
                    $pourcentage = min($pourcentage, 100);
                ?>
                <tr>
                    <td>
                        <span class="fw-bold d-block"><?= htmlspecialchars($row['titre']) ?></span>
                        <small class="text-muted">Réf: #PRJ-<?= $row['id'] ?></small>
                    </td>
                    <td style="width: 30%;">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="fw-bold"><?= $label_montant ?></small>
                            <small class="fw-bold"><?= round($pourcentage) ?>%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar <?= $bar_color ?> progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: <?= $pourcentage ?>%"></div>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;"><?= $label_obj ?></small>
                    </td>
                    <td class="text-center">
                        <?php if(!empty($row['business_plan'])): ?>
                            <a href="uploads/<?= htmlspecialchars($row['business_plan']) ?>" target="_blank" class="btn btn-sm btn-light border">
                                <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                            </a>
                        <?php else: ?>
                            <i class="bi bi-file-earmark-x text-muted opacity-50"></i>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php 
                            $badgeClass = 'bg-warning text-dark';
                            $statusText = $row['statut'] ?? 'En attente';
                            if($row['statut'] == 'Approuve') $badgeClass = 'bg-success';
                            if($row['statut'] == 'archive') {
                                $badgeClass = ($pourcentage >= 100) ? 'bg-dark' : 'bg-secondary';
                                $statusText = ($pourcentage >= 100) ? 'Soldé' : 'Archivé';
                            }
                        ?>
                        <span class="badge rounded-pill <?= $badgeClass ?>"><?= $statusText ?></span>
                    </td>
                    <td>
                        <a href="projet_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-dark rounded-circle shadow-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center py-5 text-muted">Aucun projet dans cette section.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
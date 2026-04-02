<?php
session_start();
require "config.php";

// 1. SÉCURITÉ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

/* 2. RÉCUPÉRATION DU PROFIL */
$user_res = $conn->query("SELECT * FROM entrepreneures WHERE id = $user_id");
$user = $user_res->fetch_assoc();
$photo = !empty($user['photo_profil']) ? "uploads/".$user['photo_profil'] : "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";

/* 3. STATISTIQUES FINANCIÈRES */
$sql_recu = "SELECT SUM(i.montant) as total_recu FROM investissements i 
             INNER JOIN projets p ON i.id_projet = p.id 
             WHERE p.entrepreneure_id = $user_id AND i.statut = 'valide'";
$total_recu = (float)($conn->query($sql_recu)->fetch_assoc()['total_recu'] ?? 0);

$sql_paye = "SELECT SUM(r.montant_rembourse) as total_paye FROM remboursements r
             INNER JOIN investissements i ON r.id_investissement = i.id_inv
             INNER JOIN projets p ON i.id_projet = p.id
             WHERE p.entrepreneure_id = $user_id";
$total_rembourse = (float)($conn->query($sql_paye)->fetch_assoc()['total_paye'] ?? 0);

/* 4. RÉCUPÉRATION DES NOUVELLES OFFRES (CORRIGÉ) */
// On s'assure de bien prendre 'taux_interet' avec un X
$sql_offres = "SELECT i.id_inv, i.montant, i.taux_interet, 
               p.titre as projet_nom, inv.nom_complet as investisseur_nom 
               FROM investissements i
               JOIN projets p ON i.id_projet = p.id
               JOIN investisseurs inv ON i.id_investisseur = inv.id
               WHERE p.entrepreneure_id = $user_id 
               AND (i.statut_offre = 'en_attente' OR i.statut = 'en_attente')
               AND (i.preuve_url IS NULL OR i.preuve_url = '')";
$result_offres = $conn->query($sql_offres);

/* 5. RÉCUPÉRATION DES PAIEMENTS À CONFIRMER */
$sql_attente = "SELECT i.id_inv, i.montant, i.preuve_url, p.titre as projet_nom, inv.nom_complet as investisseur_nom 
               FROM investissements i
               JOIN projets p ON i.id_projet = p.id
               JOIN investisseurs inv ON i.id_investisseur = inv.id
               WHERE p.entrepreneure_id = $user_id 
               AND i.preuve_url IS NOT NULL AND i.preuve_url != ''
               AND i.statut != 'valide'";
$result_attente = $conn->query($sql_attente);

/* 6. INVESTISSEMENTS ACTIFS */
$sql_actifs = "SELECT i.*, p.titre as projet_nom, inv.nom_complet as investisseur_nom,
                (i.montant + (i.montant * COALESCE(i.taux_interet, 0) / 100)) as montant_total_du,
                (SELECT COALESCE(SUM(montant_rembourse), 0) FROM remboursements r WHERE r.id_investissement = i.id_inv) as deja_paye
                FROM investissements i
                JOIN projets p ON i.id_projet = p.id
                JOIN investisseurs inv ON i.id_investisseur = inv.id
                WHERE p.entrepreneure_id = $user_id AND i.statut = 'valide'";
$invests_actifs = $conn->query($sql_actifs);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Entrepreneure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --main-pink: #d63384; --sidebar-dark: #1e293b; }
        body { background:#f8fafc; font-family: 'Inter', sans-serif; }
        .sidebar { width:260px; height:100vh; position:fixed; background:var(--sidebar-dark); color:white; padding-top:20px; z-index: 1000; }
        .nav-label { font-size: 0.7rem; color: #64748b; letter-spacing: 1px; padding: 20px 20px 5px; text-transform: uppercase; font-weight: bold; }
        .sidebar a { color:#cbd5e1; display:block; padding:12px 20px; text-decoration:none; transition: 0.2s; font-size: 0.9rem; }
        .sidebar a:hover, .sidebar a.active { background:#334155; color:white; border-left: 4px solid var(--main-pink); }
        .sidebar .logout { color: #f87171 !important; margin-top: 10px; }
        .main { margin-left:260px; padding:40px; }
        .stat-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); border: 1px solid #edf2f7; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 2rem; }
        .bg-pink { background-color: var(--main-pink) !important; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4">
        <img src="<?= $photo ?>" class="rounded-circle mb-2 border border-2 border-pink" style="width:70px; height:70px; object-fit:cover;">
        <h6 class="text-white mb-0 fw-bold"><?= htmlspecialchars($user['nom'] ?? 'Utilisatrice') ?></h6>
        <span class="badge bg-pink" style="font-size:0.6rem;">ENTREPRENEURE</span>
    </div>

    <nav>
        <div class="nav-label">Principal</div>
        <a href="dashboard_entrepreneure.php" class="active"><i class="bi bi-grid-1x2 me-2"></i> Tableau de bord</a>
        <a href="mes_projets.php"><i class="bi bi-rocket-takeoff me-2"></i> Mes Projets</a>
        <a href="historique_remboursements.php"><i class="bi bi-cash-stack me-2"></i> Historique Payes</a>

        <div class="nav-label">Commerce & Projets</div>
        <a href="ajouter_produit.php"><i class="bi bi-bag-plus me-2"></i> Nouveau Produit</a>
        <a href="ajouter_projet.php"><i class="bi bi-plus-circle me-2"></i> Nouveau Projet</a>

        <div class="nav-label">Compte</div>
        <a href="modifier_profil.php"><i class="bi bi-person-gear me-2"></i> Mon Profil</a>
        <a href="logout.php" class="logout"><i class="bi bi-power me-2"></i> Déconnexion</a>
    </nav>
</div>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Tableau de bord</h2>
        <span class="text-muted small"><?= date('d M Y') ?></span>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="stat-card" style="border-left: 5px solid var(--main-pink);">
                <small class="text-muted fw-bold text-uppercase">Total Fonds Reçus</small>
                <h3 class="fw-bold mt-2 text-pink" style="color: var(--main-pink);"><?= number_format($total_recu, 0, ',', ' ') ?> FCFA</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card" style="border-left: 5px solid #10b981;">
                <small class="text-muted fw-bold text-uppercase">Total Remboursé</small>
                <h3 class="fw-bold text-success mt-2"><?= number_format($total_rembourse, 0, ',', ' ') ?> FCFA</h3>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold text-muted"><i class="bi bi-bell-fill text-warning me-2"></i> Nouvelles propositions d'investissement</h6>
        </div>
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead class="table-light small text-muted">
                    <tr>
                        <th>Investisseur</th>
                        <th>Projet</th>
                        <th>Montant</th>
                        <th>Taux Proposé (%)</th> 
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($result_offres && $result_offres->num_rows > 0): ?>
                    <?php while($offre = $result_offres->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($offre['investisseur_nom']) ?></td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?= htmlspecialchars($offre['projet_nom']) ?>
                                </span>
                            </td>
                            <td class="fw-bold text-primary">
                                <?= number_format($offre['montant'], 0, ',', ' ') ?> F
                            </td>
                            <td class="fw-bold text-info">
                                <?= (!empty($offre['taux_interet'])) ? htmlspecialchars($offre['taux_interet']) . " %" : "0 %" ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="valider_offre.php?id=<?= $offre['id_inv'] ?>&action=accepte" class="btn btn-success btn-sm px-3 rounded-pill">Accepter</a>
                                    <a href="valider_offre.php?id=<?= $offre['id_inv'] ?>&action=refuse" class="btn btn-outline-danger btn-sm px-3 rounded-pill" onclick="return confirm('Refuser ?')">Refuser</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?> 
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-4 text-muted text-center">Aucune proposition disponible pour le moment.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-custom border-warning border-top border-4">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold text-warning"><i class="bi bi-cash-coin me-2"></i> Paiements reçus (À confirmer)</h6>
        </div>
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead class="table-light small">
                    <tr><th>Investisseur</th><th>Montant</th><th>Justificatif</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if($result_attente && $result_attente->num_rows > 0): ?>
                        <?php while($paya = $result_attente->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($paya['investisseur_nom']) ?></td>
                            <td class="text-primary fw-bold"><?= number_format($paya['montant'], 0, ',', ' ') ?> F</td>
                            <td><a href="<?= $paya['preuve_url'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Voir reçu</a></td>
                            <td><a href="confirmer_reception.php?id=<?= $paya['id_inv'] ?>" class="btn btn-warning btn-sm px-3 text-white rounded-pill">Confirmer réception</a></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="py-4 text-muted small">Aucun paiement en attente.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold text-success"><i class="bi bi-shield-check me-2"></i> Suivi des investissements actifs</h6>
        </div>
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead class="table-light small">
                    <tr><th>Investisseur</th><th>Dû Total (Taux inclus)</th><th>Déjà Payé</th><th>Reste à payer</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if($invests_actifs && $invests_actifs->num_rows > 0): ?>
                        <?php while($inv = $invests_actifs->fetch_assoc()): 
                            $reste = max(0, $inv['montant_total_du'] - $inv['deja_paye']);
                        ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($inv['investisseur_nom']) ?></td>
                            <td><?= number_format($inv['montant_total_du'], 0, ',', ' ') ?> F</td>
                            <td class="text-success"><?= number_format($inv['deja_paye'], 0, ',', ' ') ?> F</td>
                            <td class="text-danger fw-bold"><?= number_format($reste, 0, ',', ' ') ?> F</td>
                            <td>
                                <?php if($reste > 0): ?>
                                    <a href="rembourser.php?id=<?= $inv['id_inv'] ?>" class="btn btn-sm btn-dark px-3 rounded-pill">Payer une tranche</a>
                                <?php else: ?>
                                    <span class="badge bg-success rounded-pill px-3 text-white">Soldé</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="py-4 text-muted small">Aucun investissement en cours de remboursement.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
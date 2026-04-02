<?php
session_start();
require "config.php";

// 1. CORRECTION SÉCURITÉ : On vérifie le rôle 'entrepreneure'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// 2. CORRECTION REQUÊTE : On cherche les paiements FAITS par cette entrepreneure
$sql = "SELECT r.*, p.titre as projet_nom, inv.nom_complet as investisseur_nom, i.montant as capital_initial
        FROM remboursements r
        JOIN investissements i ON r.id_investissement = i.id_inv
        JOIN projets p ON i.id_projet = p.id
        JOIN investisseurs inv ON i.id_investisseur = inv.id
        WHERE p.entrepreneure_id = $user_id
        ORDER BY r.date_remboursement DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Remboursements Versés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f8fafc; color: #1e293b; }
        .main-card { background: white; border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .thead-pink { background: #d63384; color: white; }
        .btn-back { border-radius: 10px; border: 1px solid #e2e8f0; background: white; color: #64748b; }
        .btn-back:hover { background: #f1f5f9; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-clock-history text-pink"></i> Mes Paiements Effectués</h2>
            <p class="text-muted small">Historique complet des remboursements que vous avez versés.</p>
        </div>
        <a href="dashboard_entrepreneure.php" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i> Retour au Dashboard
        </a>
    </div>

    <div class="main-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-pink">
                    <tr>
                        <th class="ps-4">Date du Paiement</th>
                        <th>Projet Concerné</th>
                        <th>Investisseur</th>
                        <th>Montant Versé</th>
                        <th class="pe-4">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($r = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?= date('d/m/Y', strtotime($r['date_remboursement'])) ?></div>
                                    <small class="text-muted"><?= date('H:i', strtotime($r['date_remboursement'])) ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($r['projet_nom']) ?></span></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($r['investisseur_nom']) ?></td>
                                <td class="fw-bold text-success">
                                   - <?= number_format($r['montant_rembourse'], 0, ',', ' ') ?> FCFA
                                </td>
                                <td class="pe-4">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3">
                                        <i class="bi bi-check2-circle me-1"></i> Confirmé
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-cash-stack fs-1"></i></div>
                                <p class="mb-0">Vous n'avez effectué aucun remboursement pour le moment.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
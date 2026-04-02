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
   REQUÊTE : RÉCUPÉRER LES GAINS
========================= */
$query = "
    SELECT 
        r.id_remb, 
        r.montant_rembourse, 
        r.date_remboursement, 
        r.preuve_paiement,
        r.taux_interet,
        p.titre AS projet_nom,
        p.photo AS projet_photo,
        i.montant AS mise_initiale
    FROM remboursements r
    JOIN investissements i ON r.id_investissement = i.id_inv
    JOIN projets p ON i.id_projet = p.id
    WHERE i.id_investisseur = ?
    ORDER BY r.date_remboursement DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_inv_auth);
$stmt->execute();
$liste_gains = $stmt->get_result();

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_inv_auth);
$stmt->execute();
$liste_gains = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Gains | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background:#f4f6f9; font-family:'Inter', sans-serif; }
        .card-gains { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .badge-gain { background: rgba(0,158,96,0.1); color: #009E60; font-weight: 700; }
        .icon-circle { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #e9ecef; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="dashboard_investisseur.php" class="btn btn-white shadow-sm rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Retour au Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="card card-gains p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-1 text-dark">Détails des versements reçus</h3>
                        <p class="text-muted small">Historique complet de vos retours sur investissement (ROI)</p>
                    </div>
                    <i class="bi bi-cash-coin text-success display-5"></i>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Projet Source</th>
                                <th>Méthode</th>
                                <th class="text-end">Montant Reçu</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php if ($liste_gains->num_rows > 0): ?>
        <?php while ($row = $liste_gains->fetch_assoc()): ?>
        <tr>
            <td class="small fw-bold text-secondary">
                <?= date('d/m/Y H:i', strtotime($row['date_remboursement'])) ?>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <img src="uploads/<?= htmlspecialchars($row['projet_photo']) ?>" 
                         class="rounded-2 me-3" style="width:45px;height:40px;object-fit:cover;"
                         onerror="this.src='https://via.placeholder.com/45x40'">
                    <div>
                        <span class="fw-bold d-block"><?= htmlspecialchars($row['projet_nom']) ?></span>
                        <small class="text-muted">Taux : <?= $row['taux_interet'] ?>%</small>
                    </div>
                </div>
            </td>
            <td>
                <?php if(!empty($row['preuve_paiement'])): ?>
                    <a href="uploads/<?= $row['preuve_paiement'] ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill">
                        <i class="bi bi-file-earmark-check"></i> Voir reçu
                    </a>
                <?php else: ?>
                    <span class="badge bg-light text-muted border px-3 rounded-pill">En attente de reçu</span>
                <?php endif; ?>
            </td>
            <td class="text-end">
                <span class="badge bg-success-subtle text-success fs-6 px-3 py-2 rounded-pill">
                    + <?= number_format($row['montant_rembourse'], 0, ',', ' ') ?> FCFA
                </span>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="text-center py-5 text-muted">Aucun gain enregistré.</td>
        </tr>
    <?php endif; ?>
</tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-white rounded-4 shadow-sm border-start border-success border-4">
                <p class="small mb-0 text-muted">
                    <i class="bi bi-info-circle me-2"></i> 
                    Les fonds sont généralement versés sur votre moyen de paiement par défaut sous 24h à 48h après validation par l'administration.
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
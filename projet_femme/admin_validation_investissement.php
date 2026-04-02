<?php
session_start();
require "config.php";

// Sécurité : Vérifier si l'utilisateur est bien un admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

// Récupérer les investissements en attente avec les noms des projets et des investisseurs
$sql = "SELECT i.*, p.titre AS projet_titre, inv.nom_complet AS investisseur_nom 
        FROM investir i
        JOIN projets p ON i.projet_id = p.id
        JOIN investisseurs inv ON i.investisseur_id = inv.id
        WHERE i.statut_vir = 'en_attente'
        ORDER BY i.date_invest DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des Paiements | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Validations des Investissements</h2>
        <span class="badge bg-primary"><?= $result->num_rows ?> en attente</span>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Investisseur</th>
                        <th>Projet</th>
                        <th>Montant</th>
                        <th>Référence (ID)</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($row['date_invest'])) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['investisseur_nom']) ?></td>
                                <td><?= htmlspecialchars($row['projet_titre']) ?></td>
                                <td class="text-success fw-bold"><?= number_format($row['montant_investi'], 0, ',', ' ') ?> FCFA</td>
                                <td><code><?= htmlspecialchars($row['ref_vir']) ?></code></td>
                                <td class="text-center">
                                    <a href="traiter_action_admin.php?id=<?= $row['id'] ?>&action=approuver" 
                                       class="btn btn-sm btn-success me-2" onclick="return confirm('Confirmer la réception des fonds ?')">
                                        <i class="bi bi-check-circle"></i> Valider
                                    </a>
                                    <a href="traiter_action_admin.php?id=<?= $row['id'] ?>&action=rejeter" 
                                       class="btn btn-sm btn-danger" onclick="return confirm('Rejeter cette transaction ?')">
                                        <i class="bi bi-x-circle"></i> Rejeter
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted fst-italic">
                                Aucune transaction en attente de validation.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
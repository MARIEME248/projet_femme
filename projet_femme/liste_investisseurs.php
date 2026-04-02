<?php
session_start();
require "config.php";

/* 🔐 Sécurité : uniquement entrepreneure */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

/* 📋 Récupération des investisseurs liés à ses projets */
$sql = "SELECT inv.nom_complet, inv.email, inv.telephone,
               i.montant, i.statut,
               p.titre AS projet_nom
        FROM investissements i
        INNER JOIN investisseurs inv ON inv.id = i.id_investisseur
        INNER JOIN projets p ON p.id = i.id_projet
        WHERE p.entrepreneure_id = $user_id
        ORDER BY i.id_inv DESC";

$resultat = $conn->query($sql);

if (!$resultat) {
    die("Erreur SQL : " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes Investisseurs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body { background:#f8fafc; }
.card-custom { border:none; border-radius:15px; box-shadow:0 4px 12px rgba(0,0,0,0.05); }
</style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Mes Investisseurs</h2>
        <a href="dashboard_entrepreneure.php" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left"></i> Retour au Dashboard
        </a>
    </div>

    <div class="card card-custom p-4 bg-white">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Investisseur</th>
                        <th>Contact</th>
                        <th>Projet</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($resultat->num_rows > 0): ?>
                    <?php while($row = $resultat->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold">
                            <?= htmlspecialchars($row['nom_complet']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['email']) ?><br>
                            <small><?= htmlspecialchars($row['telephone']) ?></small>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['projet_nom']) ?>
                        </td>

                        <td class="fw-bold text-success">
                            <?= number_format($row['montant'], 0, ',', ' ') ?> F
                        </td>

                        <td>
                            <?php
                            $statut = strtolower(trim($row['statut']));
                            $badge = 'secondary';

                            if ($statut === 'valide' || $statut === 'validé') $badge = 'success';
                            if ($statut === 'refuse') $badge = 'danger';
                            if ($statut === 'en_attente') $badge = 'warning';
                            ?>
                            <span class="badge bg-<?= $badge ?>">
                                <?= ucfirst($statut) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Aucun investisseur pour le moment.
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
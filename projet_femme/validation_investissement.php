<?php
session_start();
require "config.php";

// Vérification de sécurité
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    die("Accès non autorisé.");
}

if (isset($_GET['id'])) {
    $id_investissement = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // On met à jour le statut uniquement si l'investissement appartient à un projet de cette entrepreneure
    $sql = "UPDATE investissements i 
            JOIN projets p ON i.id_projet = p.id 
            SET i.statut = 'validé' 
            WHERE i.id = ? AND p.entrepreneure_id = ?";
            
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$id_investissement, $user_id])) {
        // Redirection avec un message de succès
        header("Location: dashboard_entrepreneure.php?status=success");
    } else {
        header("Location: dashboard_entrepreneure.php?status=error");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Validation Investissements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<h3>Vérifier les preuves</h3>

<table class="table align-middle">
    <thead>
        <tr>
            <th>Investisseur</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $investissements->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['nom_complet']) ?></td>
            <td class="fw-bold"><?= number_format($row['montant'], 0, ',', ' ') ?> FCFA</td>
            <td>
                <?php if($row['statut'] == 'validé'): ?>
                    <span class="badge bg-success rounded-pill">Confirmé</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark rounded-pill">En attente</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if($row['statut'] == 'en attente'): ?>
                    <a href="valider_investissement.php?id=<?= $row['id'] ?>" 
                       class="btn btn-sm btn-success shadow-sm"
                       onclick="return confirm('Confirmez-vous avoir reçu ce paiement ?')">
                        <i class="bi bi-check-lg"></i> Approuver
                    </a>
                <?php else: ?>
                    <span class="text-muted small"><i class="bi bi-shield-check"></i> Terminé</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a href="dashboard_entrepreneure.php" class="btn btn-secondary">Retour</a>

</body>
</html>
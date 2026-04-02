<?php
session_start();
require "config.php";

// 1. SÉCURITÉ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'investisseur') {
    header("Location: connexion.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. REQUÊTE SQL (Corrigée avec id_inv et photo)
$sql = "SELECT i.*, p.titre AS projet_titre, p.photo AS projet_photo 
        FROM investissements i 
        JOIN projets p ON i.id_projet = p.id 
        WHERE i.id_inv = ? 
        ORDER BY i.date_investissement DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$resultat = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Investissements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4">Historique de mes investissements</h2>
        <div class="card shadow-sm">
            <div class="card-body">
               <table class="table align-middle">
    <thead class="table-light">
        <tr>
            <th>Projet</th>
            <th>Montant</th>
            <th>Date</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($resultat->num_rows > 0): ?>
            <?php while($row = $resultat->fetch_assoc()): ?>
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <img src="uploads/<?php echo htmlspecialchars($row['projet_photo']); ?>" 
                             class="rounded me-3" 
                             style="width: 50px; height: 40px; object-fit: cover; border: 1px solid #eee;">
                        
                        <span class="fw-bold"><?php echo htmlspecialchars($row['projet_titre']); ?></span>
                    </div>
                </td>
                <td class="text-success fw-bold">
                    <?php echo number_format($row['montant'], 0, ',', ' '); ?> FCFA
                </td>
                <td>
                    <small class="text-muted">
                        <?php echo date('d/m/Y', strtotime($row['date_investissement'])); ?>
                    </small>
                </td>
                <td>
                    <span class="badge bg-success-subtle text-success border border-success px-3">Confirmé</span>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center py-4 text-muted">Vous n'avez pas encore investi dans un projet.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
            </div>
        </div>
        <a href="dashboard_investisseur.php" class="btn btn-secondary mt-3">Retour au Dashboard</a>
    </div>
</body>
</html>
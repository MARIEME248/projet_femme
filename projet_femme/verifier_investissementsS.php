<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit;
}

$user_id   = (int) $_SESSION['user_id'];
$id_projet = isset($_GET['id_projet']) ? (int) $_GET['id_projet'] : 0;

if ($id_projet <= 0) {
    die("Projet invalide.");
}

/* Vérifier que le projet appartient à l'entrepreneure */
$stmt_check = $conn->prepare("
    SELECT titre 
    FROM projets 
    WHERE id = ? AND entrepreneure_id = ?
");
$stmt_check->bind_param("ii", $id_projet, $user_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$projet = $result_check->fetch_assoc();
$stmt_check->close();

if (!$projet) {
    die("Accès refusé.");
}

/* Récupérer tous les investissements du projet */
$stmt = $conn->prepare("
    SELECT i.*, inv.nom_complet
    FROM investissements i
    JOIN investisseurs inv ON i.id_inv = inv.id
    WHERE i.id_projet = ?
    ORDER BY i.date_investissement DESC
");
$stmt->bind_param("i", $id_projet);
$stmt->execute();
$investissements = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Investissements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<h3>Investissements pour : <?= htmlspecialchars($projet['titre']) ?></h3>
<table class="table table-bordered bg-white align-middle">

<thead class="table-light">
<tr>
    <th>Investisseur</th>
    <th>Montant</th>
    <th>Statut</th>
    <th>Date</th>
    <th>Preuve</th>
</tr>
</thead>

<tbody>

<?php if($investissements && $investissements->num_rows > 0): ?>

<?php while($row = $investissements->fetch_assoc()): ?>

<tr>
    <td>
        👤 <?= htmlspecialchars($row['nom_complet']) ?>
    </td>

    <td class="fw-bold text-success">
        <?= number_format($row['montant'],0,',',' ') ?> FCFA
    </td>

    <td>
        <?php
        switch($row['statut']) {
            case 'validé':
                echo '<span class="badge bg-success">Validé</span>';
                break;
            case 'en attente':
                echo '<span class="badge bg-warning text-dark">En attente</span>';
                break;
            case 'refuse':
                echo '<span class="badge bg-danger">Refusé</span>';
                break;
            default:
                echo '<span class="badge bg-secondary">Inconnu</span>';
        }
        ?>
    </td>

    <td>
        <?= date('d M Y', strtotime($row['date_investissement'])) ?>
    </td>

    <td>
        <?php if(!empty($row['preuve_url'])): ?>
            <a href="<?= htmlspecialchars($row['preuve_url']) ?>" 
               target="_blank" 
               class="btn btn-sm btn-info">
               📎 Voir preuve
            </a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="5" class="text-center text-muted py-4">
        Aucun investissement pour ce projet.
    </td>
</tr>

<?php endif; ?>

</tbody>
</table>

<a href="dashboard_entrepreneure.php" class="btn btn-secondary">Retour</a>

</body>
</html>
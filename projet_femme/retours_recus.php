<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'investisseur') {
    header("Location: connexion.php");
    exit;
}

$id_inv_auth = (int)$_SESSION['user_id'];

// Requête pour récupérer les remboursements
$sql = "SELECT r.id_remb, r.montant_rembourse, r.date_remboursement, r.preuve_paiement, p.titre as projet_nom 
        FROM remboursements r
        JOIN investissements i ON r.id_investissement = i.id_inv
        JOIN projets p ON i.id_projet = p.id
        WHERE i.id_investisseur = ?
        ORDER BY r.date_remboursement DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_inv_auth);
$stmt->execute();
$retours = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des gains</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background:#f4f7f6; padding: 50px; font-family: 'Segoe UI', sans-serif; }
        .table-card { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: none; }
        .btn-pdf { background: #ffeef0; color: #dc3545; border: 1px solid #f5c2c7; transition: 0.3s; }
        .btn-pdf:hover { background: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Mes Retours Reçus 💰</h2>
        <a href="dashboard_investisseur.php" class="btn btn-outline-secondary rounded-pill">Retour</a>
    </div>

    <div class="card table-card p-4">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Projet</th>
                    <th>Montant Reçu</th>
                    <th>Justificatif</th>
                    <th class="text-end">Réf.</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $retours->fetch_assoc()): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($row['date_remboursement'])) ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($row['projet_nom']) ?></td>
                    <td class="text-success fw-bold">+ <?= number_format($row['montant_rembourse'], 0, ',', ' ') ?> FCFA</td>
                    <td>
                        <?php 
                        $file = trim($row['preuve_paiement']);
                        
                        if (!empty($file)) {
                            // On s'assure que le chemin commence par uploads/
                            $path = (strpos($file, 'uploads/') === 0) ? $file : "uploads/" . $file;
                            
                            // On force l'ajout du .pdf si il n'est pas dans la base
                            if (pathinfo($path, PATHINFO_EXTENSION) == '') {
                                $path .= ".pdf";
                            }
                            
                            // On vérifie si le fichier existe vraiment sur le serveur XAMPP
                            if (file_exists($path)) {
                                echo '<a href="'.$path.'" target="_blank" class="btn btn-sm btn-pdf rounded-pill px-3">
                                        <i class="bi bi-file-pdf"></i> Ouvrir le PDF
                                      </a>';
                            } else {
                                echo '<span class="text-danger small"><i class="bi bi-x-circle"></i> Fichier absent sur le serveur</span>';
                            }
                        } else {
                            echo '<span class="text-muted small">Aucun fichier</span>';
                        }
                        ?>
                    </td>
                    <td class="text-end text-muted">#<?= $row['id_remb'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
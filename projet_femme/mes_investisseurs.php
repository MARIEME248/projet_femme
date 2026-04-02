<?php
session_start();
require "config.php";

// 1. Vérification connexion
if (!isset($_SESSION['user_id'])) {
    die("Erreur : Vous n'êtes pas connectée.");
}

$user_id = (int)$_SESSION['user_id'];

// 2. Requête SQL
$sql = "SELECT inv.id, inv.nom_complet, inv.email, inv.telephone, 
        SUM(i.montant) as total_investi
        FROM investisseurs inv
        JOIN investissements i ON inv.id = i.id_investisseur
        JOIN projets p ON i.id_projet = p.id
        WHERE p.entrepreneure_id = $user_id AND i.statut_offre = 'accepte'
        GROUP BY inv.id";

$result = $conn->query($sql);
?> <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Investisseurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; color: #333; }
        .investor-card { background: white; border-radius: 15px; padding: 20px; border: none; }
        .text-pink { color: #d63384; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="fw-bold mb-4">Mes Partenaires Financiers</h2>
        
        <div class="row">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($inv = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card investor-card shadow-sm">
                            <h5 class="fw-bold text-dark"><?= htmlspecialchars($inv['nom_complet']) ?></h5>
                            <p class="text-pink fw-bold"><?= number_format($inv['total_investi'], 0, ',', ' ') ?> FCFA</p>
                            <div class="small text-muted">
                                <i class="bi bi-envelope"></i> <?= htmlspecialchars($inv['email']) ?><br>
                                <i class="bi bi-telephone"></i> <?= htmlspecialchars($inv['telephone']) ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Aucun investisseur actif trouvé.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
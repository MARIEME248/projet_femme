<?php
session_start();
require "config.php";

// 1. SÉCURITÉ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header('Location: connexion.php');
    exit();
}

$user_id = intval($_SESSION['user_id']);
$message = "";

// 2. SUPPRESSION D'UN PRODUIT
if (isset($_GET['delete'])) {
    $id_prod = intval($_GET['delete']);
    // On vérifie que le produit appartient bien à cette femme avant de supprimer
    $check = $conn->query("SELECT photo FROM produits WHERE id = $id_prod AND entrepreneure_id = $user_id");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        // Supprimer le fichier image du dossier uploads
        if(file_exists("uploads/".$row['photo'])) unlink("uploads/".$row['photo']);
        
        $conn->query("DELETE FROM produits WHERE id = $id_prod");
        $message = "<div class='alert alert-success'>Produit supprimé avec succès.</div>";
    }
}

// 3. RÉCUPÉRATION DES PRODUITS DE L'ENTREPRENEURE
$sql = "SELECT * FROM produits WHERE entrepreneure_id = $user_id ORDER BY date_publication DESC";
$mes_produits = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Produits | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .product-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .sidebar-space { margin-left: 280px; padding: 30px; }
        /* Réutilisation de ton style sidebar */
        .sidebar { width: 280px; height: 100vh; position: fixed; background: #0f172a; color: white; padding: 2rem 1.5rem; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="fw-bold text-success mb-4">Ivoire Féminin</h4>
    <nav class="nav flex-column gap-2">
        <a href="dashboard_entrepreneure.php" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="mes_projets.php" class="nav-link text-white"><i class="bi bi-rocket me-2"></i> Mes Projets</a>
        <a href="mes_produits.php" class="nav-link text-white bg-success rounded"><i class="bi bi-basket me-2"></i> Mes Produits</a>
        <a href="ajouter_produit.php" class="nav-link text-secondary"><i class="bi bi-plus-circle me-2"></i> Ajouter un Produit</a>
        <hr>
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-power me-2"></i> Déconnexion</a>
    </nav>
</div>

<div class="sidebar-space">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Catalogue de mes produits</h2>
        <a href="ajouter_produit.php" class="btn btn-success rounded-pill px-4">+ Nouveau Produit</a>
    </div>

    <?= $message ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Produit</th>
                        <th>Prix</th>
                        <th>Date de publication</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($mes_produits->num_rows > 0): ?>
                        <?php while($prod = $mes_produits->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?= $prod['photo'] ?>" class="product-thumb me-3" onerror="this.src='https://via.placeholder.com/60'">
                                    <div>
                                        <div class="fw-bold"><?= htmlspecialchars($prod['nom']) ?></div>
                                        <small class="text-muted text-truncate d-inline-block" style="max-width: 200px;"><?= htmlspecialchars($prod['description']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-success-subtle text-success fs-6"><?= number_format($prod['prix'], 0, ',', ' ') ?> FCFA</span></td>
                            <td class="text-muted"><?= date('d/m/Y', strtotime($prod['date_publication'])) ?></td>
                            <td class="text-end pe-4">
                                <a href="modifier_produit.php?id=<?= $prod['id'] ?>" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil"></i></a>
                                <a href="mes_produits.php?delete=<?= $prod['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">Vous n'avez pas encore présenté de produits.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
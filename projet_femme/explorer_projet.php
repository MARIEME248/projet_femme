<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php"; 

// 1. DÉTERMINATION DU RÔLE (Très important pour l'aiguillage)
$is_investor = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    // On vérifie si le rôle est strictement 'investisseur'
    if (trim(strtolower($_SESSION['role'])) === 'investisseur') {
        $is_investor = true;
    }
}

// 2. RÉCUPÉRATION DES PROJETS
$sql = "SELECT * FROM projets WHERE statut = 'Approuve' ORDER BY id DESC"; 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Explorer les Projets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --green-ci: #009E60; --orange-ci: #FF8200; }
        .project-card { border: none; border-radius: 15px; transition: 0.3s; background: white; height: 100%; display: flex; flex-direction: column; }
        .project-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .btn-action { background: var(--green-ci); color: white; border-radius: 25px; font-weight: bold; border: none; padding: 10px; transition: 0.2s; text-decoration: none; text-align: center; }
        .btn-action:hover { background: #007d4c; color: white; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="fw-bold text-center mb-5">Découvrez les projets</h2>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($p = $result->fetch_assoc()): 
                
                // --- L'AIGUILLAGE SE FAIT ICI ---
                if ($is_investor) {
                    // L'investisseur va vers la page de négociation
                    $destination = "details_projet.php";
                    $texte_bouton = "Investir / Négocier";
                } else {
                    // Le public/entrepreneure va vers la page descriptive
                    $destination = "projet_detail.php";
                    $texte_bouton = "Voir les détails";
                }
            ?>
            <div class="col-md-4">
                <div class="card project-card shadow-sm">
                    <img src="uploads/<?= htmlspecialchars($p['photo']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x200'">
                    
                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="fw-bold"><?= htmlspecialchars($p['titre']) ?></h5>
                        <p class="text-muted small"><?= substr(htmlspecialchars($p['description']), 0, 80) ?>...</p>
                        
                        <div class="mt-auto">
                            <div class="mb-3">
                                <span class="text-success fw-bold"><?= number_format($p['cout_projet'], 0, ',', ' ') ?> FCFA</span>
                            </div>
                            
                            <a href="<?= $destination ?>?id=<?= $p['id'] ?>" class="btn-action w-100 d-block">
                                <?= $texte_bouton ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
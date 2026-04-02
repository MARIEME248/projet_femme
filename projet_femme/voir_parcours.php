<?php
require "config.php";

// 1. Récupération de l'ID depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Requête pour obtenir les infos de cette femme précise
$sql = "SELECT * FROM femmes_inspirantes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultat = $stmt->get_result();
$f = $resultat->fetch_assoc();

// Si l'ID n'existe pas, on retourne à la liste
if (!$f) { header("Location: femmes_inspirantes.php"); exit; }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($f['nom']) ?> | Parcours</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="femmes_inspirantes.php" class="btn btn-link text-success mb-4 p-0">
                <i class="bi bi-arrow-left"></i> ← Retour aux modèles
            </a>
            
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                <img src="uploads/<?= $f['photo'] ?>" class="w-100" style="height: 400px; object-fit: cover;">
                
                <div class="card-body p-5">
                    <span class="badge bg-success mb-3"><?= $f['categorie'] ?></span>
                    <h1 class="fw-bold mb-4"><?= htmlspecialchars($f['nom']) ?></h1>
                    
                    <p style="font-size: 1.2rem; line-height: 1.8; color: #444; text-align: justify;">
                        <?= nl2br(htmlspecialchars($f['histoire'])) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
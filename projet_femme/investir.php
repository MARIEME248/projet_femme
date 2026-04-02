<?php
session_start();
require "config.php";
$id_pro = intval($_GET['id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Envoyer ma preuve</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <h4 class="fw-bold mb-4">Déclarer mon investissement</h4>
                <form action="traitement_investir.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_pro" value="<?= $id_pro ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Montant versé (FCFA)</label>
                        <input type="number" name="montant" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Capture d'écran du reçu (Preuve)</label>
                        <input type="file" name="preuve" class="form-control" required accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Envoyer pour validation</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
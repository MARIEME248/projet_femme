<?php
session_start();
require "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header('Location: connexion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Produit | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background:#f8f9fa; }
        .form-card { border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.1); border:none; background:#fff; }
        .asterisk { color: #dc3545; font-weight: bold; margin-left: 3px; }
        .btn-success { background:#009E60; border:none; padding: 12px; font-weight: 600; }
        .form-label { font-weight: 600; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="d-flex align-items-center mb-4">
                    <a href="dashboard_entrepreneure.php" class="btn btn-light rounded-circle me-3"><i class="bi bi-arrow-left"></i></a>
                    <h2 class="fw-bold m-0">Nouveau produit boutique</h2>
                </div>

                <div class="card form-card p-4">
                    <form action="traitement_produit.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">NOM DU PRODUIT <span class="asterisk">*</span></label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">CATÉGORIE <span class="asterisk">*</span></label>
                            <select name="categorie" id="catProduit" class="form-select" onchange="toggleAutre('catProduit', 'autreCatDiv')" required>
                                <option value="">Choisir...</option>
                                <option value="Mode africaine">Mode africaine</option>
                                <option value="Cosmétiques">Cosmétiques</option>
                                <option value="Artisanat">Artisanat</option>
                                <option value="Alimentation">Alimentation</option>
                                <option value="Autre">Autre (Précisez)</option>
                            </select>
                        </div>

                        <div class="mb-3" id="autreCatDiv" style="display: none;">
                            <label class="form-label text-success fw-bold small">PRÉCISEZ LA CATÉGORIE <span class="asterisk">*</span></label>
                            <input type="text" name="categorie_autre" id="inputAutreCat" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">PRIX UNITAIRE (MAX 60 000) <span class="asterisk">*</span></label>
                            <div class="input-group">
                                <input type="number" name="prix" class="form-control" min="1" max="60000" required>
                                <span class="input-group-text">FCFA</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">DESCRIPTION <span class="asterisk">*</span></label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">PHOTO <span class="asterisk">*</span></label>
                            <input type="file" name="photo" class="form-control" accept="image/*" required>
                        </div>

                        <button type="submit" name="ajouter" class="btn btn-success w-100"><i class="bi bi-shop me-2"></i>METTRE EN VENTE</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function toggleAutre(selectId, divId) {
        const select = document.getElementById(selectId);
        const div = document.getElementById(divId);
        const input = div.querySelector('input');
        
        if (select.value === "Autre") {
            div.style.display = "block";
            input.setAttribute("required", "required");
        } else {
            div.style.display = "none";
            input.removeAttribute("required");
            input.value = "";
        }
    }
    </script>
</body>
</html>
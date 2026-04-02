<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php";

// 1. SÉCURITÉ : L'utilisatrice doit être connectée
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$message = "";

// 2. TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrepreneure_id = $_SESSION['user_id'];
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $cout = intval($_POST['cout_projet']);
    $secteur = htmlspecialchars($_POST['secteur']); // Ajouté car présent dans ta BDD

    // Gestion des fichiers
    $upload_dir = "uploads/";
    
    $image_name = time() . "_" . $_FILES['photo']['name'];
    $pdf_name = time() . "_" . $_FILES['business_plan']['name'];

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $image_name) && 
        move_uploaded_file($_FILES['business_plan']['tmp_name'], $upload_dir . $pdf_name)) {
        
        // REQUÊTE CORRIGÉE (photo au lieu de image)
        $sql = "INSERT INTO projets (entrepreneure_id, titre, description, photo, business_plan, secteur, cout_projet, fonds_recoltes, statut, etape_suivi, date_creation) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, 'En attente', 'Analyse du dossier', NOW())";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssi", $entrepreneure_id, $titre, $description, $image_name, $pdf_name, $secteur, $cout);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success shadow-sm'>✔️ Projet <b>$titre</b> soumis ! En attente de validation admin.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur SQL : " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>⚠️ Échec de l'upload des fichiers. Vérifiez le dossier 'uploads'.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Soumettre un Projet | Valor'Elles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-send { background: #009E60; color: white; border: none; border-radius: 50px; font-weight: bold; transition: 0.3s; }
        .btn-send:hover { background: #007a4a; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-custom p-4 p-md-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Soumettre mon Projet</h2>
                    <p class="text-muted small">Remplissez les détails pour l'examen de votre dossier.</p>
                </div>

                <?= $message ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Titre du Projet</label>
                        <input type="text" name="titre" class="form-control rounded-3" placeholder="Ex: Boutique de Mode Éclat" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Secteur d'activité</label>
                        <select name="secteur" class="form-select rounded-3" required>
                            <option value="Technologie">Technologie / Digital</option>
                            <option value="Services">Services aux entreprises</option>
                            <option value="Commerce">Commerce / Boutique</option>
                            <option value="Education">Éducation / Formation</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description du projet</label>
                        <textarea name="description" class="form-control rounded-3" rows="4" placeholder="Décrivez votre vision..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Budget Total (FCFA)</label>
                        <input type="number" name="cout_projet" class="form-control rounded-3" placeholder="Ex: 5000000" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small"><i class="bi bi-image"></i> Illustration (PNG)</label>
                            <input type="file" name="photo" class="form-control" accept="image/png, image/jpeg" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small"><i class="bi bi-file-earmark-pdf"></i> Business Plan (PDF)</label>
                            <input type="file" name="business_plan" class="form-control" accept=".pdf" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-send w-100 py-3 shadow-sm">
                        <i class="bi bi-send-fill me-2"></i>Envoyer mon dossier
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <a href="dashboard_entrepreneure.php" class="text-muted small text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Annuler et retourner au tableau de bord
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php
session_start();
// Sécurité : Seule une entrepreneure connectée peut accéder
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header('Location: connexion.php');
    exit();
}

$bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");

if (isset($_POST['envoyer_projet'])) {
    $titre = htmlspecialchars($_POST['titre']);
    $secteur = htmlspecialchars($_POST['secteur']);
    $montant = floatval($_POST['montant']);
    $description = htmlspecialchars($_POST['description']);
    $user_id = $_SESSION['user_id'];

    // Gestion du fichier (Business Plan ou présentation)
    $fichier = $_FILES['document']['name'];
    $target = "uploads/projets/" . basename($fichier);
    
    if (move_uploaded_file($_FILES['document']['tmp_name'], $target)) {
        $ins = $bdd->prepare("INSERT INTO projets (entrepreneure_id, titre_projet, secteur_activite, description, montant_besoin, document_piece_jointe) VALUES (?, ?, ?, ?, ?, ?)");
        $ins->execute([$user_id, $titre, $secteur, $description, $montant, $fichier]);
        $success = "Votre projet a été soumis avec succès et est en cours d'examen !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Soumettre un Projet | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .form-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-submit { background: #009E60; color: white; border-radius: 10px; padding: 12px; border: none; }
        .btn-submit:hover { background: #007d4c; color: white; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card form-card p-4">
                    <h2 class="fw-bold text-center mb-4" style="color: #1a2a6c;">Soumettre mon Projet</h2>
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Titre du Projet</label>
                            <input type="text" name="titre" class="form-control" placeholder="Ex: Création d'une ferme avicole moderne" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Secteur d'activité</label>
                                <select name="secteur" class="form-select">
                                    <option value="Agriculture">Agriculture</option>
                                    <option value="Technologie">Technologie</option>
                                    <option value="Commerce">Commerce</option>
                                    <option value="Éducation">Éducation</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Besoin de financement (FCFA)</label>
                                <input type="number" name="montant" class="form-control" placeholder="Ex: 5000000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description détaillée</label>
                            <textarea name="description" class="form-control" rows="5" placeholder="Expliquez votre vision..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Business Plan / Présentation (PDF)</label>
                            <input type="file" name="document" class="form-control" accept=".pdf,.doc,.docx" required>
                        </div>

                        <button type="submit" name="envoyer_projet" class="btn btn-submit w-100 fw-bold">ENVOYER MON DOSSIER</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
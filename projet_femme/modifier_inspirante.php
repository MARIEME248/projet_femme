<?php
session_start();

// 1. CONNEXION BDD
$host = 'localhost'; $dbname = 'projet_femme'; $user = 'root'; $pass = '';
try { 
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur de connexion : ' . $e->getMessage()); }

// 2. RÉCUPÉRATION DU PROFIL
if (!isset($_GET['id'])) { header("Location: admin_liste_inspirantes.php"); exit; }
$id = intval($_GET['id']);

$query = $bdd->prepare("SELECT * FROM femmes_inspirantes WHERE id = ?");
$query->execute([$id]);
$f = $query->fetch(PDO::FETCH_ASSOC);

if (!$f) { die("Erreur : Ce profil n'existe pas."); }

// 3. TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $categorie = $_POST['categorie'];
    $histoire = $_POST['histoire'];
    $photo_nom = $f['photo']; // On garde l'ancienne par défaut

    // Gestion de la nouvelle photo
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/inspirantes/";
        
        // Création du dossier si inexistant
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_nom = time() . "_" . bin2hex(random_bytes(4)) . "." . $extension;
        
        move_uploaded_file($_FILES['photo']['tmp_name'], $target_dir . $photo_nom);
    }

    // MISE À JOUR
    $sql = "UPDATE femmes_inspirantes SET nom = :nom, categorie = :cat, histoire = :hist, photo = :pic WHERE id = :id";
    $update = $bdd->prepare($sql);
    
    $resultat = $update->execute([
        ':nom'  => $nom,
        ':cat'  => $categorie,
        ':hist' => $histoire,
        ':pic'  => $photo_nom,
        ':id'   => $id
    ]);

    if ($resultat) {
        // Redirection vers la liste des inspirantes avec message
        header("Location: admin_liste_inspirantes.php?msg=Profil mis à jour avec succès");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier <?= htmlspecialchars($f['nom']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8fafc; }
        .card { border-radius: 15px; border: none; }
        .btn-success { background-color: #009E60; border: none; }
        .btn-success:hover { background-color: #007e4d; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="card shadow-sm p-4 mx-auto" style="max-width: 700px;">
            <div class="d-flex align-items-center mb-4">
                <a href="admin_liste_inspirantes.php" class="btn btn-light rounded-circle me-3"><i class="bi bi-arrow-left"></i></a>
                <h3 class="m-0 fw-bold">Modifier le profil</h3>
            </div>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nom complet</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($f['nom']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Catégorie</label>
                    <input type="text" name="categorie" class="form-control" value="<?= htmlspecialchars($f['categorie']) ?>" required placeholder="ex: Business, Politique...">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Histoire / Parcours</label>
                    <textarea name="histoire" class="form-control" rows="8" required><?= htmlspecialchars($f['histoire']) ?></textarea>
                </div>

                <div class="mb-4 p-3 bg-light rounded border">
                    <label class="form-label fw-bold small d-block">Photo de profil</label>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <?php 
                        $img_view = "uploads/inspirantes/" . $f['photo'];
                        if(!file_exists($img_view) || empty($f['photo'])) $img_view = "https://via.placeholder.com/100";
                        ?>
                        <img src="<?= $img_view ?>" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                        <div>
                            <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                            <small class="text-muted">Laissez vide pour conserver l'image actuelle.</small>
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">ENREGISTRER LES MODIFICATIONS</button>
                    </div>
                    <div class="col-md-4">
                        <a href="admin_liste_inspirantes.php" class="btn btn-outline-secondary w-100 py-2">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
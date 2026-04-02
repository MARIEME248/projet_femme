<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$id_projet = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* =====================
   RÉCUPÉRER LE PROJET
===================== */
$stmt = $conn->prepare("SELECT * FROM projets WHERE id = ? AND entrepreneure_id = ?");
$stmt->bind_param("ii", $id_projet, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$projet = $result->fetch_assoc();
$stmt->close();

if (!$projet) {
    die("Projet introuvable ou accès refusé.");
}
/* =====================
   MODIFICATION
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $secteur = trim($_POST['secteur']); // Nouveau champ récupéré
    $description = trim($_POST['description']);
    $cout_projet = floatval($_POST['cout_projet']); // Assurez-vous que le nom correspond au formulaire

    $stmt_update = $conn->prepare("
        UPDATE projets 
        SET titre = ?, secteur = ?, description = ?, cout_projet = ?
        WHERE id = ? AND entrepreneure_id = ?
    ");

    // "sssdii" -> string, string, string, double, integer, integer
    $stmt_update->bind_param("sssdii", $titre, $secteur, $description, $cout_projet, $id_projet, $user_id);

    if ($stmt_update->execute()) {
        header("Location: dashboard_entrepreneure.php");
        exit();
    } else {
        echo "Erreur : " . $stmt_update->error;
    }
    $stmt_update->close();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Projet | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm mx-auto p-4 border-0" style="max-width: 600px; border-radius: 15px;">
            <h4 class="fw-bold text-success mb-4">Modifier mon projet</h4>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold">Titre du projet</label>
                    <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($projet['titre']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($projet['description']) ?></textarea>
                </div>

                <div class="mb-3">
    <label class="form-label fw-bold">Montant recherché (FCFA)</label>
    <input type="number" name="cout_projet" class="form-control" value="<?= $projet['cout_projet'] ?>" required>
</div>
                <div class="mb-3">
    <label class="form-label fw-bold">Titre du projet</label>
    <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($projet['titre']) ?>" required>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Secteur d'activité</label>
    <select name="secteur" class="form-select" required>
        <?php 
        $secteurs = ["Agriculture", "Commerce", "Technologie", "Éducation", "Santé", "Artisanat", "Restauration", "Services", "Autre"];
        foreach($secteurs as $s): 
            $selected = ($projet['secteur'] == $s) ? 'selected' : '';
        ?>
            <option value="<?= $s ?>" <?= $selected ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Description</label>
    <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($projet['description']) ?></textarea>
</div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Image actuelle</label><br>
                    <img src="uploads/<?= $projet['photo'] ?>" class="rounded mb-2" style="width: 100px; height: 70px; object-fit: cover;">
                    <input type="file" name="img_projet" class="form-control">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success fw-bold py-2 rounded-pill">METTRE À JOUR</button>
                    <a href="dashboard_entrepreneure.php" class="btn btn-link text-muted mt-2">Retour au tableau de bord</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
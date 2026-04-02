<?php
session_start();
require "config.php";

// 1. SÉCURITÉ : Vérifier si c'est bien un investisseur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'investisseur') {
    header('Location: connexion.php');
    exit();
}

$user_id = intval($_SESSION['user_id']);
$message = "";

// 2. RÉCUPÉRATION DES DONNÉES DE L'INVESTISSEUR
// Note : J'utilise la table 'investisseurs'
$res = $conn->query("SELECT * FROM investisseurs WHERE id = $user_id");
$user = $res->fetch_assoc();

// 3. TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // --- GESTION DE LA PHOTO DE PROFIL ---
    if (!empty($_FILES['photo']['name'])) {
        $img_nom = $_FILES['photo']['name'];
        $img_tmp = $_FILES['photo']['tmp_name'];
        $extension = pathinfo($img_nom, PATHINFO_EXTENSION);
        $nouveau_nom = "invest_" . $user_id . "_" . time() . "." . $extension;
        $destination = "uploads/" . $nouveau_nom;

        if (!is_dir('uploads')) mkdir('uploads', 0777, true);

        if (move_uploaded_file($img_tmp, $destination)) {
            // Supprimer l'ancienne photo si elle existe pour économiser de l'espace
            if (!empty($user['photo_profil']) && file_exists("uploads/" . $user['photo_profil'])) {
                unlink("uploads/" . $user['photo_profil']);
            }
            $conn->query("UPDATE investisseurs SET photo_profil = '$nouveau_nom' WHERE id = $user_id");
        }
    }

    // --- GESTION DU MOT DE PASSE ---
    $sql_password_part = "";
    if (!empty($password)) {
        if ($password === $confirm_password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql_password_part = ", mot_de_passe = '$hashed_password'";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'>Les mots de passe ne correspondent pas.</div>";
        }
    }

    // --- MISE À JOUR FINALE ---
    if (empty($message)) { 
        $sql_update = "UPDATE investisseurs SET email = '$email' $sql_password_part WHERE id = $user_id";
        if ($conn->query($sql_update)) {
            $message = "<div class='alert alert-success shadow-sm'><i class='bi bi-check-circle-fill'></i> Profil mis à jour avec succès !</div>";
            // Rafraîchir les données affichées
            $res = $conn->query("SELECT * FROM investisseurs WHERE id = $user_id");
            $user = $res->fetch_assoc();
        } else {
            $message = "<div class='alert alert-danger'>Erreur lors de la mise à jour.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil Investisseur | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --invest-blue: #0d6efd; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .card-profil { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); background: #fff; }
        .img-preview { width: 110px; height: 110px; object-fit: cover; border: 4px solid var(--invest-blue); padding: 2px; }
        .form-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #495057; font-weight: 700; }
        .btn-invest { background-color: var(--invest-blue); color: white; border-radius: 50px; font-weight: 600; }
        .btn-invest:hover { background-color: #0b5ed7; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-profil p-4">
                <div class="text-center mb-4">
                    <img src="<?= !empty($user['photo_profil']) ? 'uploads/'.$user['photo_profil'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' ?>" 
                         class="rounded-circle img-preview mb-3">
                    <h4 class="fw-bold m-0"><?= htmlspecialchars($user['nom_complet'] ?? 'Investisseur') ?></h4>
                    <span class="badge bg-primary mt-2">COMPTE INVESTISSEUR</span>
                </div>

                <?= $message ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Email de contact <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control rounded-pill bg-light" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Photo de profil </label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="p-3 bg-light rounded-4 mb-4">
                        <h6 class="fw-bold mb-3 small text-primary"><i class="bi bi-lock-fill"></i> SÉCURITÉ DU COMPTE</h6>
                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control rounded-pill" placeholder="Laisser vide pour garder l'actuel">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" name="confirm_password" class="form-control rounded-pill" placeholder="Répéter le mot de passe">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-invest w-100 py-2 shadow-sm mb-3">
                        <i class="bi bi-save2 me-2"></i>Mettre à jour mon compte
                    </button>
                    
                    <div class="text-center">
                        <a href="dashboard_investisseur.php" class="text-muted small text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Retour au Tableau de bord
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
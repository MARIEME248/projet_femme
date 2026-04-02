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

// 2. RÉCUPÉRATION DES DONNÉES ACTUELLES
$res = $conn->query("SELECT * FROM entrepreneures WHERE id = $user_id");
$user = $res->fetch_assoc();

// 3. TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $conn->real_escape_string($_POST['nom']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // --- GESTION DE LA PHOTO ---
    if (!empty($_FILES['photo']['name'])) {
        $img_nom = $_FILES['photo']['name'];
        $img_tmp = $_FILES['photo']['tmp_name'];
        $extension = pathinfo($img_nom, PATHINFO_EXTENSION);
        $nouveau_nom = "profil_" . $user_id . "_" . time() . "." . $extension;
        $destination = "uploads/" . $nouveau_nom;

        if (!is_dir('uploads')) mkdir('uploads', 0777, true);

        if (move_uploaded_file($img_tmp, $destination)) {
            if (!empty($user['photo_profil']) && file_exists("uploads/" . $user['photo_profil'])) {
                unlink("uploads/" . $user['photo_profil']);
            }
            $conn->query("UPDATE entrepreneures SET photo_profil = '$nouveau_nom' WHERE id = $user_id");
        }
    }

    // --- GESTION DU MOT DE PASSE ---
    $sql_password_part = "";
    if (!empty($password)) {
        if ($password === $confirm_password) {
            // On hache le mot de passe pour la sécurité
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql_password_part = ", mot_de_passe = '$hashed_password'";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'>Les mots de passe ne correspondent pas.</div>";
        }
    }

    // --- MISE À JOUR FINALE ---
    if (empty($message)) { // Si aucune erreur de mot de passe
        $sql_update = "UPDATE entrepreneures SET nom = '$nom', email = '$email' $sql_password_part WHERE id = $user_id";
        if ($conn->query($sql_update)) {
            $message = "<div class='alert alert-success shadow-sm'>Profil mis à jour avec succès !</div>";
            // Rafraîchir les données
            $res = $conn->query("SELECT * FROM entrepreneures WHERE id = $user_id");
            $user = $res->fetch_assoc();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Profil | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .card-profil { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .img-preview { width: 100px; height: 100px; object-fit: cover; border: 3px solid #d63384; padding: 3px; }
        .form-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: #6c757d; }
        .btn-pink { background-color: #d63384; color: white; border-radius: 50px; }
        .btn-pink:hover { background-color: #b92b70; color: white; }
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
                    <h4 class="fw-bold">Paramètres du Profil</h4>
                </div>

                <?= $message ?>

                <form method="POST" enctype="multipart/form-data">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">Informations Générales</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control rounded-pill" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Changer la photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <h6 class="fw-bold mb-3 border-bottom pb-2">Sécurité (Laisser vide pour ne pas changer)</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control rounded-pill" placeholder="********">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Confirmer le mot de passe</label>
                        <input type="password" name="confirm_password" class="form-control rounded-pill" placeholder="********">
                    </div>
                    
                    <button type="submit" class="btn btn-pink w-100 fw-bold py-2 shadow-sm mb-3">
                        Sauvegarder les modifications
                    </button>
                    <a href="dashboard_entrepreneure.php" class="btn btn-light w-100 rounded-pill text-muted small">
                        <i class="bi bi-arrow-left"></i> Annuler et retourner
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
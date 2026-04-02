<?php
session_start();
require "config.php"; // Utilise $conn (MySQLi)

$erreur = "";

if (isset($_POST['connexion'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $autorises = ['approuve', 'approuvé', 'valide', 'validé', 'active'];

    // --- 1. TEST ADMIN ---
    $sql_admin = "SELECT * FROM administrateurs WHERE email = '$email' LIMIT 1";
    $res_admin = mysqli_query($conn, $sql_admin);
    if ($res_admin && mysqli_num_rows($res_admin) > 0) {
        $user = mysqli_fetch_assoc($res_admin);
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['role'] = 'admin';
            header("Location: admin.php");
            exit();
        }
    }

    // --- 2. TEST ENTREPRENEURE ---
    $sql_ent = "SELECT * FROM entrepreneures WHERE email = '$email' LIMIT 1";
    $res_ent = mysqli_query($conn, $sql_ent);
    if ($res_ent && mysqli_num_rows($res_ent) > 0) {
        $user = mysqli_fetch_assoc($res_ent);
        if (password_verify($password, $user['password'])) {
            $st = strtolower(trim($user['statut'] ?? ''));
            if (in_array($st, $autorises)) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = 'entrepreneure';
                header("Location: dashboard_entrepreneure.php");
                exit();
            } else {
                $erreur = "Compte entrepreneure non validé.";
            }
        }
    }

    // --- 3. TEST INVESTISSEUR (Le bloc qui nous intéresse) ---
    $sql_inv = "SELECT * FROM investisseurs WHERE email = '$email' LIMIT 1";
    $res_inv = mysqli_query($conn, $sql_inv);
    if ($res_inv && mysqli_num_rows($res_inv) > 0) {
        $user = mysqli_fetch_assoc($res_inv);
        if (password_verify($password, $user['password'])) {
            $st = strtolower(trim($user['statut'] ?? ''));
            if (in_array($st, $autorises)) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = 'investisseur';
                $_SESSION['nom'] = $user['nom_complet'];
                header("Location: dashboard_investisseur.php");
                exit();
            } else {
                $erreur = "Votre compte investisseur n'est pas encore approuvé par l'admin.";
            }
        }
    }

    // Si on arrive ici, c'est que rien n'a marché
    if (empty($erreur)) {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; font-family: sans-serif; }
        .login-card { max-width: 400px; width: 100%; margin: auto; padding: 30px; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-pink { background: #d63384; color: white; width: 100%; padding: 10px; border-radius: 8px; border: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center mb-4" style="color: #d63384;">Connexion</h3>

    <?php if(!empty($erreur)): ?>
        <div class="alert alert-danger small"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="votre@email.com">
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Mot de passe</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <button type="submit" name="connexion" class="btn btn-pink">SE CONNECTER</button>
    </form>
</div>

</body>
</html>
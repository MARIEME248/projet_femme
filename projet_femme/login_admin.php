<?php
session_start();
require_once "config.php"; // Ton fichier avec $conn = new mysqli(...)

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // 1. Préparation de la requête avec MySQLi
        $stmt = $conn->prepare("SELECT id_admin, nom_admin, password FROM administrateurs WHERE email = ?");
        $stmt->bind_param("s", $email); // "s" signifie que l'email est une chaîne (string)
        $stmt->execute();
        
        // 2. Récupération du résultat
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        // 3. Vérification
        if ($admin) {
            // Vérification du mot de passe haché
          if ($admin && password_verify($password, $admin['password'])) {
           // On crée les variables de session EXACTEMENT comme ton admin.php les attend
            $_SESSION['admin_loge'] = true; 
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_nom'] = $admin['nom_admin'];
    
           header("Location: admin.php");
             exit();
            }else {
                $error = "Le mot de passe est incorrect.";
            }
        } else {
            $error = "Cet email n'existe pas dans la table administrateurs.";
        }
        $stmt->close();
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a2a6c; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 30px; border-radius: 15px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div class="login-box">
    <h3 class="text-center fw-bold mb-4" style="color: #1a2a6c;">ADMINISTRATION</h3>
    
    <?php if($error): ?>
        <div class="alert alert-danger py-2 small text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@ivoirefemme.ci" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background:#1a2a6c; border:none;">SE CONNECTER</button>
    </form>
</div>

</body>
</html>
<?php
session_start();
// Connexion BDD
$bdd = new PDO('mysql:host=localhost;dbname=projet_femme;charset=utf8', 'root', '');

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password_saisi = $_POST['password'];

    // 1. On cherche l'utilisatrice par son email uniquement
    $req = $bdd->prepare("SELECT * FROM entrepreneures WHERE email = ?");
    $req->execute([$email]);
    $user = $req->fetch();

    // 2. On vérifie si l'utilisateur existe ET si le mot de passe correspond
    if ($user && password_verify($password_saisi, $user['password'])) {
        // Le mot de passe est correct !
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        
        header('Location: dashboard_entrepreneure.php');
        exit();
    } else {
        echo "Email ou mot de passe incorrect.";
    }
}
?>
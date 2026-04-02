<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: connexion.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Entrepreneure</title>
</head>
<body>
    <h1>Bienvenue <?php echo $_SESSION['nom']; ?> 👩‍💼</h1>
    <p>Vous êtes connectée en tant qu’Entrepreneure.</p>

    <a href="deconnexion.php">Se déconnecter</a>
</body>
</html>

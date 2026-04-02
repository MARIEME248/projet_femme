<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'projet_femme';

try {
    // 1. Connexion sans base d'abord pour être sûr
    $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Création de la base si elle a disparu par erreur
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");

    // 3. Création forcée de la table
    $query = "CREATE TABLE IF NOT EXISTS administrateurs (
        id_admin INT AUTO_INCREMENT PRIMARY KEY,
        nom_admin VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255),
        role VARCHAR(20)
    )";
    $pdo->exec($query);

    // 4. Nettoyage et Insertion
    $pdo->exec("DELETE FROM administrateurs");
    
    $email = "admin@ivoirefemme.ci";
    $password = password_hash("Admin2026!", PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO administrateurs (nom_admin, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(["Super Admin", $email, $password, "admin"]);

    echo "<h1 style='color:green'>✅ OPÉRATION RÉUSSIE !</h1>";
    echo "La table a été recréée et l'admin a été inséré.<br>";
    echo "Email : <b>admin@ivoirefemme.ci</b><br>";
    echo "Mot de passe : <b>Admin2026!</b><br><br>";
    echo "<a href='connexion.php'>Essayer de se connecter maintenant</a>";

} catch (Exception $e) {
    echo "<h1 style='color:red'>❌ ÉCHEC CRITIQUE</h1>";
    echo "Erreur : " . $e->getMessage();
}
?>
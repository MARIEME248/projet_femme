<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Sécurité Admin */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

/* Connexion BDD */
$host = 'localhost';
$dbname = 'projet_femme';
$user = 'root';
$pass = '';

try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}

/* Refuser l'investissement */
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sécurité
    $stmt = $bdd->prepare("UPDATE investissements SET statut='refuse' WHERE id_inv = ?");
    $stmt->execute([$id]);
}

header("Location: admin.php");
exit();
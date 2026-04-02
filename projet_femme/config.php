<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "projet_femme";

// Connexion en mode MySQLi
$conn = mysqli_connect($host, $user, $pass, $db);

// Vérification de la connexion
if (!$conn) {
    die("La connexion a échoué : " . mysqli_connect_error());
}

// Support des accents (UTF-8)
mysqli_set_charset($conn, "utf8");
?>
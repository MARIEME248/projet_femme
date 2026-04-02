<?php
require "config.php";
session_start();

$user_id = $_SESSION['user_id'] ?? 'NON CONNECTÉ';

echo "<h3>Diagnostic du Système</h3>";
echo "ID Utilisateur en session : " . $user_id . "<br>";

// 1. Vérifier la table investissements
$res = $conn->query("SHOW COLUMNS FROM investissements");
echo "<h4>Colonnes dans 'investissements' :</h4><ul>";
while($col = $res->fetch_assoc()) { echo "<li>" . $col['Field'] . "</li>"; }
echo "</ul>";

// 2. Vérifier s'il y a des offres 'en attente'
$check_offres = $conn->query("SELECT COUNT(*) as nb FROM investissements WHERE statut = 'en attente'");
$nb = $check_offres->fetch_assoc()['nb'];
echo "Nombre d'offres en attente dans la base : <b>$nb</b><br>";

// 3. Vérifier le lien avec vos projets
if($user_id !== 'NON CONNECTÉ') {
    $check_liens = $conn->query("SELECT p.id, p.titre FROM projets p WHERE p.entrepreneure_id = $user_id");
    echo "<h4>Vos projets trouvés :</h4><ul>";
    while($p = $check_liens->fetch_assoc()) { echo "<li>ID: " . $p['id'] . " - " . $p['titre'] . "</li>"; }
    echo "</ul>";
}
?>
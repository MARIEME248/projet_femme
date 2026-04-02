<?php
require_once "config.php";
$pass_clair = "TonMotDePasse123"; // Le mot de passe que tu taperas au login
$hash = password_hash($pass_clair, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE administrateurs SET password = ? WHERE email = ?");
$email = "admin@ivoirefemme.ci";
$stmt->bind_param("ss", $hash, $email);
$stmt->execute();

if($stmt->affected_rows > 0) {
    echo "Mot de passe haché avec succès ! Tu peux maintenant te connecter.";
} else {
    echo "L'email n'a pas été trouvé dans la table.";
}
?>
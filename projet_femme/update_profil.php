<?php
session_start();
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $bio = htmlspecialchars($_POST['bio']);

    // Gestion de la nouvelle photo
    if (!empty($_FILES['new_photo']['name'])) {
        $img_nom = time() . "_" . $_FILES['new_photo']['name'];
        $dest = "uploads/profils/" . $img_nom;
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir('uploads/profils')) { mkdir('uploads/profils', 0777, true); }

        if (move_uploaded_file($_FILES['new_photo']['tmp_name'], $dest)) {
            // Mettre à jour avec la photo
            $req = $bdd->prepare("UPDATE entrepreneures SET nom = ?, email = ?, biographie = ?, photo_profil = ? WHERE id = ?");
            $req->execute([$nom, $email, $bio, $img_nom, $user_id]);
        }
    } else {
        // Mettre à jour sans changer la photo
        $req = $bdd->prepare("UPDATE entrepreneures SET nom = ?, email = ?, biographie = ? WHERE id = ?");
        $req->execute([$nom, $email, $bio, $user_id]);
    }

    header('Location: dashboard_entrepreneure.php?msg=profil_updated');
    exit();
}
?>
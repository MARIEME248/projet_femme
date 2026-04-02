<?php
session_start();

// 1. CONFIGURATION
$host = 'localhost';
$dbname = 'projet_femme';
$user = 'root';
$pass = '';

try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 2. CRÉATION DU DOSSIER UPLOADS
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    // 3. RÉCUPÉRATION ET SÉCURISATION DES DONNÉES
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $telephone = htmlspecialchars($_POST['indicatif'] . $_POST['telephone']);
    $pays = htmlspecialchars($_POST['pays']);
    $region = htmlspecialchars($_POST['region']);
    $ville = htmlspecialchars($_POST['ville']);
    $numero_cni = htmlspecialchars($_POST['numero_cni']);
    
    // --- NOUVEAU : DÉFINITION DU STATUT ---
    $statut = 'en_attente';

    // 4. GESTION DE LA PHOTO DE PROFIL
    $nom_photo = "default.png"; 
    if (isset($_FILES['photo_profil']) && $_FILES['photo_profil']['error'] == 0) {
        $extension = pathinfo($_FILES['photo_profil']['name'], PATHINFO_EXTENSION);
        $nom_photo = "profile_" . time() . "_" . uniqid() . "." . $extension;
        move_uploaded_file($_FILES['photo_profil']['tmp_name'], "uploads/" . $nom_photo);
    }

    // 5. GESTION DES AUTRES PIÈCES JOINTES
    $cni_recto = "";
    if (isset($_FILES['cni_recto']) && $_FILES['cni_recto']['error'] == 0) {
        $cni_recto = "recto_" . time() . "_" . uniqid() . "." . pathinfo($_FILES['cni_recto']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['cni_recto']['tmp_name'], "uploads/" . $cni_recto);
    }

    $cni_verso = "";
    if (isset($_FILES['cni_verso']) && $_FILES['cni_verso']['error'] == 0) {
        $cni_verso = "verso_" . time() . "_" . uniqid() . "." . pathinfo($_FILES['cni_verso']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['cni_verso']['tmp_name'], "uploads/" . $cni_verso);
    }

    // 6. INSERTION DANS LA BASE (Inclusion de la colonne 'statut')
    $sql = "INSERT INTO entrepreneures (nom, prenom, email, password, telephone, pays, region, ville, numero_cni, photo_profil, cni_recto, cni_verso, statut) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $bdd->prepare($sql);
    $stmt->execute([
        $nom, $prenom, $email, $password, $telephone, 
        $pays, $region, $ville, $numero_cni, 
        $nom_photo, $cni_recto, $cni_verso,
        $statut // <-- On ajoute la variable ici
    ]);

    // 7. SÉCURITÉ : On ne connecte pas l'utilisateur tout de suite !
    // On vide la session par précaution pour éviter toute connexion automatique
    session_unset();
    session_destroy();

    // Redirection vers la page de remerciement et d'attente
    header('Location: attente_validation.php');
    exit();
}
?>
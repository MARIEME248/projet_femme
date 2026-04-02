<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php"; 

/**
 * Ce fichier traite l'inscription d'un nouvel investisseur
 * Il récupère les données du formulaire, gère les uploads et insère en BDD.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. RÉCUPÉRATION DES DONNÉES TEXTUELLES
    $nom        = trim($_POST['nom_complet'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $confirm_pw = $_POST['confirm_password'] ?? '';
    $indicatif  = $_POST['indicatif'] ?? '';
    $telephone  = trim($_POST['telephone'] ?? '');
    $tel_complet = $indicatif . " " . $telephone;
    $rib        = trim($_POST['compte_bancaire'] ?? '');
    $role       = 'investisseur';

    // 2. VÉRIFICATIONS DE SÉCURITÉ DE BASE
    if (empty($nom) || empty($email) || empty($password)) {
        die("Erreur : Veuillez remplir tous les champs obligatoires.");
    }

    if ($password !== $confirm_pw) {
        die("Erreur : Les mots de passe ne correspondent pas.");
    }

    // Hachage du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 3. GESTION DES DOSSIERS ET UPLOADS
    $dossier_dest = "uploads/investisseurs/";
    if (!is_dir($dossier_dest)) {
        mkdir($dossier_dest, 0777, true);
    }

    // Fonction d'upload sécurisée
    function uploader($inputName, $folder) {
        if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] == 0) {
            $nom_origine = $_FILES[$inputName]['name'];
            $extension = strtolower(pathinfo($nom_origine, PATHINFO_EXTENSION));
            
            // Extensions autorisées
            $autorise = ['jpg', 'jpeg', 'png', 'pdf'];
            
            if (in_array($extension, $autorise)) {
                $nouveau_nom = time() . "_" . $inputName . "_" . uniqid() . "." . $extension;
                if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $folder . $nouveau_nom)) {
                    return $nouveau_nom;
                }
            }
        }
        return null;
    }

    // Récupération des noms de fichiers
    $photo_profil    = uploader('photo_profil', $dossier_dest);
    $cni_recto       = uploader('cni_inv', $dossier_dest); // Doit correspondre au name HTML
    $cni_verso       = uploader('cni_verso', $dossier_dest);
    $preuve_activite = uploader('preuve_activite', $dossier_dest);

    // 4. INSERTION DANS LA BASE DE DONNÉES
    // On utilise $conn (défini dans ton config.php)
    $sql = "INSERT INTO investisseurs (nom_complet, email, password, telephone, photo_profil, cni_recto, cni_verso, preuve_activite, compte_rib, role) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // "ssssssssss" signifie que nous envoyons 10 chaînes de caractères (strings)
        $stmt->bind_param("ssssssssss", 
            $nom, 
            $email, 
            $password_hash, 
            $tel_complet, 
            $photo_profil, 
            $cni_recto, 
            $cni_verso, 
            $preuve_activite, 
            $rib, 
            $role
        );

        if ($stmt->execute()) {
            // Inscription réussie -> Redirection vers la page de connexion
            header("Location: connexion.php?success=1");
            exit();
        } else {
            echo "Erreur lors de l'enregistrement : " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Erreur de préparation de la requête : " . $conn->error;
    }
} else {
    // Si quelqu'un tente d'accéder au fichier directement sans le formulaire
    header("Location: inscription_investisseur.php");
    exit();
}
?>
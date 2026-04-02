<?php
session_start();
require "config.php"; 

// --- DÉTECTION DE LA CONNEXION ---
// On s'assure d'avoir une variable utilisable quel que soit le nom dans config.php
if (isset($bdd)) { $db = $bdd; } 
elseif (isset($conn)) { $db = $conn; } 
else { die("Erreur : Aucune connexion à la base de données trouvée ($bdd ou $conn)."); }

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// 1. Récupération de l'ID du message
$msg_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($msg_id <= 0) {
    die("Erreur : ID du message invalide.");
}

// 2. RÉCUPÉRATION DU MESSAGE (Version PDO sécurisée)
$sql = "SELECT c.*, p.titre AS projet_titre 
        FROM commentaires_prives c
        JOIN projets p ON c.projet_id = p.id
        WHERE c.id = ? AND (c.investisseur_id = ? OR c.entrepreneure_id = ?)";

$stmt = $db->prepare($sql);
$stmt->execute([$msg_id, $user_id, $user_id]);
$msg_original = $stmt->fetch(PDO::FETCH_ASSOC);

// --- VÉRIFICATION CRITIQUE ---
if (!$msg_original) {
    // Si on arrive ici, c'est que l'ID dans l'URL n'existe pas ou ne vous appartient pas
    die("Erreur : Message introuvable ou accès refusé. (ID recherché : $msg_id pour l'utilisateur : $user_id)");
}

// 3. Déterminer le destinataire
$id_correspondant = ($user_id == $msg_original['investisseur_id']) ? $msg_original['entrepreneure_id'] : $msg_original['investisseur_id'];

// 4. Traitement de la réponse
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message_reponse'])) {
    $reponse = trim($_POST['message_reponse']);
    
    $proj_id = $msg_original['projet_id'];
    $ent_id  = $msg_original['entrepreneure_id'];
    $inv_id  = $msg_original['investisseur_id'];
    $parent_id = ($msg_original['parent_id'] == 0 || $msg_original['parent_id'] == null) ? $msg_original['id'] : $msg_original['parent_id'];

    $insert = "INSERT INTO commentaires_prives (projet_id, entrepreneure_id, investisseur_id, message, envoyeur_role, parent_id, date_envoi, lu) 
               VALUES (?, ?, ?, ?, ?, ?, NOW(), 0)";
    
    $stmt_ins = $db->prepare($insert);
    if ($stmt_ins->execute([$proj_id, $ent_id, $inv_id, $reponse, $user_role, $parent_id])) {
        header("Location: messages.php?chat_with=" . $id_correspondant);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Répondre - Ivoire Femme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow p-4">
        <h4 class="fw-bold">Répondre au projet : <?= htmlspecialchars($msg_original['projet_titre']) ?></h4>
        
        <div class="alert alert-secondary mt-3">
            <strong>Message reçu :</strong><br>
            <?= nl2br(htmlspecialchars($msg_original['message'])) ?>
        </div>

        <form method="POST" class="mt-4">
            <textarea name="message_reponse" class="form-control" rows="5" placeholder="Votre réponse..." required></textarea>
            <button type="submit" class="btn btn-success mt-3 w-100">Envoyer la réponse</button>
        </form>
    </div>
</div>
</body>
</html>
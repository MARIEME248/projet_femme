<?php
session_start();
require "config.php";

// 1. SÉCURITÉ : On vérifie si l'utilisateur est bien connecté
if (!isset($_SESSION['user_id'])) { 
    header("Location: connexion.php"); 
    exit; 
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

/// 2. TRAITEMENT DE L'ENVOI DU MESSAGE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['message_text']) && !empty($_POST['message_text'])) {
        $correspondant_id = intval($_POST['correspondant_id']);
        $message = mysqli_real_escape_string($conn, trim($_POST['message_text']));

        // ... ton code d'insertion SQL habituel ...
        
        if (mysqli_query($conn, $insert)) {
            header("Location: messages.php?chat_with=" . $correspondant_id);
            exit;
        }
    } else {
        // Optionnel : ne rien faire ou afficher une petite erreur si le message est vide
    }
}
// On ne met PAS de "else { die('Accès refusé'); }" ici !
// Sinon, la page affichera l'erreur dès que tu l'ouvres normalement.

// 3. RÉCUPÉRATION DES CONTACTS ET DU CHAT (On garde ton code qui fonctionne)
$chat_with = isset($_GET['chat_with']) ? intval($_GET['chat_with']) : 0;

$sql_contacts = "SELECT c.*, p.titre AS projet_titre, 
                IF(c.investisseur_id = $user_id, e.nom, i.nom_complet) AS nom_correspondant,
                IF(c.investisseur_id = $user_id, c.entrepreneure_id, c.investisseur_id) AS id_correspondant
                FROM commentaires_prives c
                JOIN projets p ON c.projet_id = p.id
                LEFT JOIN entrepreneures e ON c.entrepreneure_id = e.id
                LEFT JOIN investisseurs i ON c.investisseur_id = i.id
                WHERE c.investisseur_id = $user_id OR c.entrepreneure_id = $user_id
                GROUP BY id_correspondant ORDER BY c.date_envoi DESC";
$contacts = mysqli_query($conn, $sql_contacts);

$discussion = null;
if ($chat_with > 0) {
    $sql_chat = "SELECT * FROM commentaires_prives 
                 WHERE (investisseur_id = $user_id AND entrepreneure_id = $chat_with)
                 OR (investisseur_id = $chat_with AND entrepreneure_id = $user_id)
                 ORDER BY date_envoi ASC";
    $discussion = mysqli_query($conn, $sql_chat);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messagerie - Ivoire Femme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; height: 100vh; overflow: hidden; }
        .messenger-container { height: calc(100vh - 100px); margin: 20px; background: white; border-radius: 15px; display: flex; box-shadow: 0 5px 20px rgba(0,0,0,0.1); overflow: hidden; }
        .contacts-column { width: 350px; border-right: 1px solid #eee; overflow-y: auto; }
        .chat-column { flex: 1; display: flex; flex-direction: column; background: #efeae2; }
        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; }
        .bubble { max-width: 75%; padding: 10px; border-radius: 10px; margin-bottom: 10px; font-size: 14px; }
        .bubble-me { align-self: flex-end; background: #dcf8c6; }
        .bubble-them { align-self: flex-start; background: #fff; }
        .chat-input { padding: 15px; background: #f0f2f5; }
        .contact-item { padding: 15px; border-bottom: 1px solid #f8f9fa; display: block; text-decoration: none; color: #333; }
        .contact-item.active { background: #e7f3ff; }
    </style>
</head>
<body>

<div class="p-3">
    <a href="dashboard_<?= $user_role ?>.php" class="btn btn-outline-secondary btn-sm"> Retour</a>
</div>

<div class="messenger-container">
    <div class="contacts-column">
        <div class="p-3 bg-light fw-bold">Discussions</div>
        <?php if($contacts): while($c = mysqli_fetch_assoc($contacts)): ?>
            <a href="?chat_with=<?= $c['id_correspondant'] ?>" class="contact-item <?= ($chat_with == $c['id_correspondant']) ? 'active' : '' ?>">
                <strong><?= htmlspecialchars($c['nom_correspondant']) ?></strong>
            </a>
        <?php endwhile; endif; ?>
    </div>

    <div class="chat-column">
        <?php if ($chat_with > 0): ?>
            <div class="chat-messages" id="chatBox">
                <?php if($discussion): while($msg = mysqli_fetch_assoc($discussion)): ?>
                    <div class="bubble <?= ($msg['envoyeur_role'] == $user_role) ? 'bubble-me' : 'bubble-them' ?>">
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    </div>
                <?php endwhile; endif; ?>
            </div>
            
            <div class="chat-input">
             <form action="envoyer_sms.php" method="POST">
    <input type="hidden" name="projet_id" value="<?= $id_pro ?>">
    <input type="hidden" name="correspondant_id" value="<?= $projet['entrepreneure_id'] ?>">
    
    <textarea name="message" class="form-control border-0 bg-light" rows="3" placeholder="Votre message..." required></textarea>
    
    <div class="text-end mt-2">
        <button type="submit" class="btn btn-dark rounded-pill px-4">Envoyer</button>
    </div>
</form>
            </div>
        <?php else: ?>
            <div class="m-auto text-muted">Sélectionnez une discussion</div>
        <?php endif; ?>
    </div>
</div>

<script>
    var chat = document.getElementById("chatBox");
    if(chat) chat.scrollTop = chat.scrollHeight;
</script>

</body>
</html>
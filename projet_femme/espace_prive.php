<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php"; 

// 1. Récupération de l'ID du projet
$id_pro = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Requête pour récupérer les détails du projet
$sql = "SELECT p.*, e.nom, e.prenom, e.photo_profil 
        FROM projets p 
        INNER JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pro);
$stmt->execute();
$projet = $stmt->get_result()->fetch_assoc();

if (!$projet) { 
    die("Projet introuvable."); 
}

// 3. Gestion des droits d'accès
$user_id = $_SESSION['user_id'] ?? 0;
$user_role = isset($_SESSION['role']) ? trim(strtolower($_SESSION['role'])) : '';

$is_owner = ($user_role === 'entrepreneure' && $user_id == $projet['entrepreneure_id']);
$is_investor = ($user_role === 'investisseur');
$acces_prive = ($is_owner || $is_investor);

if (!$acces_prive) {
    header("Location: projet_detail.php?id=" . $id_pro);
    exit();
}

// --- LOGIQUE DU TAUX D'INTÉRÊT PAR PALIERS ---
$budget = intval($projet['cout_projet']);
$taux_automatique = 0;

if ($budget <= 1000000) {
    $taux_automatique = 5;
} elseif ($budget <= 10000000) {
    $taux_automatique = 10;
} elseif ($budget <= 50000000) {
    $taux_automatique = 15;
} else {
    $taux_automatique = 20;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Privé - <?= htmlspecialchars($projet['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --green-ci: #009E60; --orange-ci: #FF8200; }
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; margin-bottom: 20px; }
        .chat-container { height: 400px; overflow-y: auto; background: #f9f9f9; padding: 20px; border-radius: 10px; border: 1px solid #eee; }
        .message { margin-bottom: 15px; padding: 12px 16px; border-radius: 15px; max-width: 80%; }
        .msg-me { background: var(--green-ci); color: white; margin-left: auto; border-bottom-right-radius: 2px; }
        .msg-other { background: #e9ecef; color: #333; margin-right: auto; border-bottom-left-radius: 2px; }
    </style>
</head>
<body>

<div class="container py-5">
    
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
        <span class="badge bg-dark px-3 py-2">ESPACE PRIVÉ - NÉGOCIATIONS</span>
    </div>

    <div class="card card-custom p-4 border-start border-5 border-success">
        <h2 class="fw-bold text-success mb-2"><?= htmlspecialchars($projet['titre']) ?></h2>
        <div class="d-flex align-items-center">
            <span class="fw-bold text-dark me-3">Besoin total :</span>
            <span class="fs-4 fw-bold text-success"><?= number_format($projet['cout_projet'], 0, ',', ' ') ?> FCFA</span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-chat-right-text me-2"></i>Discussion privée</h5>
                <div class="chat-container mb-3" id="chatBox">
                    <?php
                    $sql_m = "SELECT * FROM commentaires_prives WHERE projet_id = ? ORDER BY date_envoi ASC";
                    $st_m = $conn->prepare($sql_m);
                    $st_m->bind_param("i", $id_pro);
                    $st_m->execute();
                    $res_m = $st_m->get_result();
                    
                    if ($res_m->num_rows > 0):
                        while($m = $res_m->fetch_assoc()):
                            $c_est_moi = ($user_role === strtolower($m['envoyeur_role']));
                    ?>
                        <div class="message <?= $c_est_moi ? 'msg-me' : 'msg-other' ?>">
                            <small class="d-block fw-bold mb-1" style="font-size: 0.75rem;">
                                <?= $c_est_moi ? 'Moi' : ucfirst($m['envoyeur_role']) ?>
                            </small>
                            <?= htmlspecialchars($m['message']) ?>
                            <span class="d-block text-end" style="font-size: 0.6rem; opacity: 0.7;"><?= date('H:i', strtotime($m['date_envoi'])) ?></span>
                        </div>
                    <?php endwhile; else: ?>
                        <p class="text-center text-muted mt-5">Aucun message.</p>
                    <?php endif; ?>
                </div>

                <form action="envoyer_sms.php" method="POST" class="d-flex gap-2">
                    <input type="hidden" name="projet_id" value="<?= $id_pro ?>">
                    <input type="text" name="message" class="form-control" placeholder="Posez une question..." required>
                    <button type="submit" class="btn btn-success"><i class="bi bi-send"></i></button>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <?php if ($is_investor): ?>
                <div class="card card-custom p-4 border-top border-4 border-warning">
                    <h5 class="fw-bold text-warning mb-3"><i class="bi bi-cash-coin me-2"></i>Soumettre une offre</h5>
                    
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle-fill"></i> Le taux est calculé automatiquement selon le barème <strong>Ivoire Féminin</strong>.
                    </div>

                    <form action="traiter_investissement.php" method="POST">
                        <input type="hidden" name="projet_id" value="<?= $id_pro ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Montant de l'investissement (FCFA)</label>
                            <input type="number" name="montant" class="form-control bg-light" value="<?= $projet['cout_projet'] ?>" readonly>
                            <small class="text-muted" style="font-size: 0.7rem;">Offre basée sur le besoin total du projet.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Taux d'intérêt Constant (%)</label>
                            <div class="input-group">
                                <input type="number" name="taux_interet" class="form-control fw-bold text-success bg-white" value="<?= $taux_automatique ?>" readonly>
                                <span class="input-group-text bg-success text-white">%</span>
                            </div>
                            <small class="text-muted">Palier appliqué : <strong><?= $taux_automatique ?>%</strong> pour ce budget.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Durée de remboursement (mois)</label>
                            <select name="duree" class="form-select" required>
                                <option value="12">12 mois (1 an)</option>
                                <option value="24" selected>24 mois (2 ans)</option>
                                <option value="36">36 mois (3 ans)</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100 fw-bold py-3 shadow-sm">
                            VALIDER L'OFFRE DE <?= $taux_automatique ?>%
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="card card-custom p-4 bg-light border-0">
                    <h5 class="fw-bold mb-3"><i class="bi bi-shield-check me-2"></i>Vos conditions</h5>
                    <p class="small">Le taux d'intérêt proposé aux investisseurs pour votre projet de <strong><?= number_format($budget, 0, ',', ' ') ?> FCFA</strong> est fixé à :</p>
                    <div class="text-center py-3 bg-white rounded-3 border">
                         <span class="display-5 fw-bold text-success"><?= $taux_automatique ?>%</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    var chatBox = document.getElementById("chatBox");
    if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>

</body>
</html>
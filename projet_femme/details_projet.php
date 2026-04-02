<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "config.php"; 

// 1. Récupération et sécurisation de l'ID
$id_pro = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_pro <= 0) { header("Location: projets.php"); exit(); }

// 2. Requête SQL du projet (Jointure avec entrepreneures)
$sql = "SELECT p.*, e.nom, e.prenom, e.photo_profil 
        FROM projets p 
        INNER JOIN entrepreneures e ON p.entrepreneure_id = e.id 
        WHERE p.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pro);
$stmt->execute();
$result = $stmt->get_result();
$projet = $result->fetch_assoc();

if (!$projet) { die("<div class='alert alert-danger'>Erreur : Projet introuvable.</div>"); }

// --- LOGIQUE DE CALCUL (Placée avant le HTML pour éviter les erreurs Undefined) ---

// Gestion de l'image du projet (Vérification des colonnes possibles)
$img_name = $projet['image'] ?? ($projet['photo'] ?? ($projet['image_projet'] ?? ''));
$chemin_image = (!empty($img_name)) ? "uploads/" . $img_name : "uploads/default.jpg";

// Calcul du budget et du taux
$budget = intval($projet['cout_projet'] ?? 0);
if ($budget <= 1000000) { $taux = 4; } 
elseif ($budget <= 10000000) { $taux = 8; } 
elseif ($budget <= 50000000) { $taux = 10; } 
else { $taux = 15; }

// Vérification du financement actuel
$sql_sum = "SELECT SUM(montant) as total FROM investissements WHERE id_projet = ? AND statut_offre = 'accepte'";
$stmt_sum = $conn->prepare($sql_sum);
$stmt_sum->bind_param("i", $id_pro);
$stmt_sum->execute();
$res_sum = $stmt_sum->get_result()->fetch_assoc();
$total_recolte = $res_sum['total'] ?? 0;
$budget_atteint = ($total_recolte >= $budget);

$user_role = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Négociation - Ivoire Féminin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root { --green-ci: #009E60; --light-gray: #f8f9fa; }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Roboto, sans-serif; font-size: 0.85rem; color: #333; }
        
        /* Ajustement des tailles de texte */
        h4 { font-size: 1.1rem; font-weight: 700; color: #1a1a1a; }
        h6 { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; color: #666; }
        .text-small { font-size: 0.8rem; }

        .main-wrapper { height: 85vh; margin-top: 20px; }
        
        /* Sidebar Design */
        .sidebar { background: white; border-radius: 15px; height: 100%; overflow-y: auto; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .img-container { width: 100%; height: 160px; overflow: hidden; border-radius: 15px 15px 0 0; background: #eee; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }

        /* Chat Design */
        .chat-container { background: white; border-radius: 15px; height: 100%; display: flex; flex-direction: column; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .chat-body { flex-grow: 1; overflow-y: auto; padding: 15px; background: #fcfcfc; }
        
        .bubble { max-width: 80%; padding: 10px 14px; border-radius: 15px; margin-bottom: 10px; font-size: 0.9rem; line-height: 1.4; }
        .bubble-me { background: var(--green-ci); color: white; margin-left: auto; border-bottom-right-radius: 2px; }
        .bubble-other { background: #e9ecef; color: #333; border-bottom-left-radius: 2px; }

        /* Profil Cadré */
        .prof-pic { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container-fluid px-lg-5">
    <div class="row g-3 main-wrapper justify-content-center">
        
        <div class="col-md-5 col-lg-4"> 
            <div class="sidebar">
                <div class="img-container">
                    <img src="<?= $chemin_image ?>" alt="Projet" onerror="this.src='https://via.placeholder.com/400x200?text=Ivoire+Féminin'">
                </div>
                
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h4 class="mb-0"><?= htmlspecialchars($projet['titre']) ?></h4>
                        <a href="projets.php" class="btn btn-sm btn-light border-0 rounded-circle"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <p class="text-muted text-small mb-3"><i class="bi bi-geo-alt-fill text-danger"></i> <?= htmlspecialchars($projet['ville'] ?? 'Abidjan') ?></p>
                    
                    <div class="alert alert-success py-2 border-0 text-center mb-3" style="background: rgba(0,158,96,0.1);">
                        <small class="d-block fw-bold text-success" style="font-size: 0.65rem;">BUDGET DEMANDÉ</small>
                        <span class="fs-5 fw-bold text-success"><?= number_format($budget, 0, ',', ' ') ?> FCFA</span>
                    </div>

                    <div class="card p-3 border-0 bg-light mb-3" style="border-radius: 12px;">
                        <?php if ($total_recolte > 0): ?>
    <div class="alert alert-warning border-0 shadow-sm mb-3 p-2" style="background: rgba(255, 130, 0, 0.1); border-radius: 12px;">
        <div class="d-flex align-items-center">
            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                <i class="bi bi-graph-up-arrow text-white" style="font-size: 0.8rem;"></i>
            </div>
            <div>
                <small class="d-block fw-bold text-dark" style="font-size: 0.7rem;">DÉJÀ MOBILISÉS</small>
                <span class="fw-bold text-dark" style="font-size: 0.9rem;">
                    <?= number_format($total_recolte, 0, ',', ' ') ?> FCFA
                </span>
            </div>
        </div>
        <div class="progress mt-2" style="height: 5px; background: rgba(0,0,0,0.05);">
            <?php $pourcentage = min(($total_recolte / $budget) * 100, 100); ?>
            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $pourcentage ?>%"></div>
        </div>
        <small class="text-muted mt-1 d-block" style="font-size: 0.65rem;">
            <?= round($pourcentage) ?>% de l'objectif atteint par d'autres investisseurs.
        </small>
    </div>
<?php endif; ?>
                        <?php if ($budget_atteint): ?>
                            <div class="text-center py-1">
                                <span class="badge bg-secondary">Objectif Atteint</span>
                            </div>
                        <?php else: ?>
                            <form action="traiter_investissement.php" method="POST">
    <input type="hidden" name="projet_id" value="<?= $id_pro ?>">
    
    <div class="mb-2">
        <label class="text-muted fw-bold" style="font-size: 0.65rem;">MONTANT À INVESTIR</label>
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-success text-success"><i class="bi bi-cash"></i></span>
            <input type="number" name="montant_saisi" class="form-control border-success" placeholder="Ex: 500000" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="text-muted fw-bold" style="font-size: 0.65rem;">VOTRE TAUX D'INTÉRÊT (%)</label>
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-primary text-primary"><i class="bi bi-percent"></i></span>
            <input type="number" step="0.1" name="taux_interet" class="form-control border-primary" value="<?= $taux ?>" required>
            <button class="btn btn-success fw-bold px-3" type="submit">OFFRIR</button>
        </div>
        <small class="text-muted" style="font-size: 0.6rem;">* Le taux conseillé est de <?= $taux ?>%</small>
    </div>
</form>
                        <?php endif; ?>
                    </div>

                    <h6 class="border-bottom pb-1 mb-2">Description du projet</h6>
                    <p class="text-secondary text-small" style="text-align: justify; line-height: 1.5;">
                        <?= nl2br(htmlspecialchars($projet['description'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-7 col-lg-5">
            <div class="chat-container">
                <div class="p-2 border-bottom d-flex align-items-center bg-white" style="border-radius: 15px 15px 0 0;">
                    <img src="uploads/<?= $projet['photo_profil'] ?? 'user.png' ?>" class="prof-pic me-2" onerror="this.src='uploads/user.png'">
                    <div>
                        <span class="fw-bold d-block" style="font-size: 0.9rem;"><?= htmlspecialchars($projet['prenom'] . ' ' . $projet['nom']) ?></span>
                        <span class="text-success fw-medium" style="font-size: 0.65rem;"><i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> En ligne</span>
                    </div>
                </div>

                <div class="chat-body" id="chatBox">
                    <?php
                    $msgs = $conn->query("SELECT * FROM commentaires_prives WHERE projet_id = $id_pro ORDER BY date_envoi ASC");
                    if($msgs && $msgs->num_rows > 0):
                        while($m = $msgs->fetch_assoc()):
                            $is_me = (isset($user_role) && strtolower($m['envoyeur_role']) == strtolower($user_role));
                    ?>
                        <div class="bubble <?= $is_me ? 'bubble-me' : 'bubble-other' ?>">
                            <?= htmlspecialchars($m['message']) ?>
                            <div class="text-end" style="font-size: 0.6rem; opacity: 0.7; margin-top: 4px;">
                                <?= date('H:i', strtotime($m['date_envoi'])) ?>
                            </div>
                        </div>
                    <?php endwhile; else: ?>
                        <div class="text-center text-muted mt-5 small">Aucun message. Commencez la négociation.</div>
                    <?php endif; ?>
                </div>

                <div class="p-2 border-top bg-white" style="border-radius: 0 0 15px 15px;">
                    <form action="envoyer_sms.php" method="POST" class="d-flex gap-2">
                        <input type="hidden" name="projet_id" value="<?= $id_pro ?>">
                        <input type="text" name="message" class="form-control form-control-sm rounded-pill px-3 border-0 bg-light" placeholder="Écrire à l'entrepreneure..." required>
                        <button type="submit" class="btn btn-success btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-send-fill" style="font-size: 0.9rem;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
    // Scroll automatique vers le bas
    var chat = document.getElementById("chatBox");
    if(chat) { chat.scrollTop = chat.scrollHeight; }
</script>

</body>
</html>
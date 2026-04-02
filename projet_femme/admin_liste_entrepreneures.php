<?php
session_start();

// 1. CONNEXION BDD
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// 2. SÉCURITÉ (Harmonisée avec admin.php)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header('Location: connexion.php'); 
    exit(); 
}

/* 3. TRAITEMENT VALIDATION / REFUS */
if(isset($_GET['action']) && isset($_GET['id'])){
    $id_a_traiter = (int)$_GET['id'];
    $action = $_GET['action'];
    $nouveau_statut = ($action == "valider") ? "Approuve" : "Rejete";

    $stmt = $bdd->prepare("UPDATE entrepreneures SET statut = ? WHERE id = ?");
    $stmt->execute([$nouveau_statut, $id_a_traiter]);
    
    header("Location: liste_entrepreneures.php?success=1");
    exit;
}

// 4. RÉCUPÉRATION DES DONNÉES
$users = $bdd->query("SELECT * FROM entrepreneures ORDER BY date_inscription DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Entrepreneures | Documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .header-box { background: white; padding: 20px; border-left: 5px solid #009E49; border-radius: 4px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .badge-approuve { background-color: #198754; color: white; padding: 6px 12px; border-radius: 20px; }
        .badge-attente { background-color: #ffc107; color: #000; padding: 6px 12px; border-radius: 20px; }
        .badge-rejete { background-color: #dc3545; color: white; padding: 6px 12px; border-radius: 20px; }
        .btn-doc { font-size: 0.75rem; padding: 2px 8px; }
    </style>
</head>
<body class="p-4">

<div class="container-fluid">

    <div class="header-box d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Vérification des Dossiers Entrepreneures</h4>
            <small class="text-muted">Examen des pièces justificatives – Côte d’Ivoire 🇨🇮</small>
        </div>
        <a href="admin.php" class="btn btn-secondary btn-sm">
            <i class="bi bi-house-door"></i> Retour Dashboard
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Entrepreneure</th>
                        <th>Contact & Ville</th>
                        <th>Pièces Jointes</th> <th class="text-center">Statut</th>
                        <th class="text-end pe-4">Décision</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $users->fetch()): ?>
                    <tr>
                        <td class="ps-4">
                            <strong><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></strong><br>
                            <span class="badge bg-light text-dark border small"><?= htmlspecialchars($u['type_activite'] ?? 'Activité') ?></span>
                        </td>
                        <td>
                            <div class="small"><i class="bi bi-envelope"></i> <?= htmlspecialchars($u['email']) ?></div>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($u['ville'] ?? 'N/A') ?></div>
                        </td>
                        
                        <td>
                            <?php if(!empty($u['cni_recto'])): ?>
                                <a href="uploads/<?= $u['cni_recto'] ?>" target="_blank" class="btn btn-outline-primary btn-doc mb-1">
                                    <i class="bi bi-card-text"></i> CNI Recto
                                </a>
                            <?php endif; ?>
                            
                            <?php if(!empty($u['preuve_file'])): ?>
                                <a href="uploads/<?= $u['preuve_file'] ?>" target="_blank" class="btn btn-outline-info btn-doc mb-1">
                                    <i class="bi bi-file-earmark-pdf"></i> Preuve Activité
                                </a>
                            <?php endif; ?>
                            
                            <?php if(empty($u['cni_recto']) && empty($u['preuve_file'])): ?>
                                <span class="text-danger small italic">Aucun document</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?php 
                            $s = $u['statut'];
                            if($s == "Approuve") echo '<span class="badge badge-approuve">Approuvée</span>';
                            elseif($s == "Rejete") echo '<span class="badge badge-rejete">Rejetée</span>';
                            else echo '<span class="badge badge-attente">En attente</span>';
                            ?>
                        </td>

                        <td class="text-end pe-4">
                            <?php if($u['statut'] != "Approuve" && $u['statut'] != "Rejete"): ?>
                                <div class="btn-group">
                                    <a href="?action=valider&id=<?= $u['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Valider ce dossier ?')">
                                        Valider
                                    </a>
                                    <a href="?action=rejete&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Rejeter ce dossier ?')">
                                        Refuser
                                    </a>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small"><i class="bi bi-check-all"></i> Traité</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
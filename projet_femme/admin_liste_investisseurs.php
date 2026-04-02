<?php
session_start();

// 1. CONNEXION BDD
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { 
    die('Erreur : ' . $e->getMessage()); 
}

// 2. SÉCURITÉ (Admin seulement)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header('Location: connexion.php'); 
    exit(); 
}

/* 3. TRAITEMENT VALIDATION / REFUS */
if(isset($_GET['action']) && isset($_GET['id'])){
    $id_a_traiter = (int)$_GET['id'];
    $action = $_GET['action'];
    $nouveau_statut = ($action == "valider") ? "Approuve" : "Rejete";

    $stmt = $bdd->prepare("UPDATE investisseurs SET statut = ? WHERE id = ?");
    $stmt->execute([$nouveau_statut, $id_a_traiter]);
    
    header("Location: admin_liste_investisseurs.php?success=1");
    exit;
}

// 4. RÉCUPÉRATION DES DONNÉES
$users = $bdd->query("SELECT * FROM investisseurs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Investisseurs | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .header-box { background: white; padding: 20px; border-left: 5px solid #0056b3; border-radius: 4px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .badge-approuve { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .badge-attente { background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
        .badge-rejete { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    </style>
</head>
<body class="p-4">

<div class="container-fluid">

    <div class="header-box d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 text-primary"><i class="bi bi-shield-check"></i> Vérification des Profils Investisseurs</h4>
            <small class="text-muted">Conformité KYC – Ivoire Féminin</small>
        </div>
        <a href="admin.php" class="btn btn-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-house-door"></i> Retour Dashboard
        </a>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Statut mis à jour avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Investisseur</th>
                        <th>Coordonnées</th>
                        <th>Documents</th>
                        <th>Statut du Compte</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $users->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-weight: bold;">
                                    <?= strtoupper(substr($row['nom_complet'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($row['nom_complet']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['role']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <small><i class="bi bi-envelope"></i> <?= htmlspecialchars($row['email']) ?></small><br>
                            <small><i class="bi bi-telephone"></i> <?= htmlspecialchars($row['telephone']) ?></small>
                        </td>
                        <td>
                            <a href="uploads/investisseurs/<?= $row['cni_recto'] ?>" target="_blank" class="btn btn-sm btn-outline-primary mb-1">
                                <i class="bi bi-file-earmark-person"></i> CNI
                            </a><br>
                            
                            <?php if(!empty($row['preuve_activite'])): ?>
                                <a href="uploads/investisseurs/<?= $row['preuve_activite'] ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-briefcase"></i> Activité
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['statut'] == 'Approuve'): ?>
                                <span class="badge badge-approuve"><i class="bi bi-check-circle"></i> Approuvé</span>
                            <?php elseif($row['statut'] == 'Rejete'): ?>
                                <span class="badge badge-rejete"><i class="bi bi-x-circle"></i> Rejeté</span>
                            <?php else: ?>
                                <span class="badge badge-attente"><i class="bi bi-clock"></i> En attente</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['statut'] == 'En attente' || empty($row['statut'])): ?>
                                <a href="?action=valider&id=<?= $row['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Approuver ce profil ?')">Approuver</a>
                                <a href="?action=rejeter&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Rejeter ce profil ?')">Rejeter</a>
                            <?php else: ?>
                                <span class="text-muted small italic">Traité</span>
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
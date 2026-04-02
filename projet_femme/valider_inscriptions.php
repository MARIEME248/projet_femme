<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_loge'])) { header('Location: login_admin.php'); exit(); }

$host = 'localhost'; $dbname = 'projet_femme'; $user = 'root'; $pass = '';
try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// --- LOGIQUE DE VALIDATION (Pour les deux types) ---
if (isset($_GET['action']) && isset($_GET['id']) && isset($_GET['type'])) {
    $id = (int)$_GET['id'];
    $table = ($_GET['type'] == 'invest') ? 'investisseurs' : 'entrepreneures';
    $statut = ($_GET['action'] == 'approuver') ? 'Approuve' : 'Rejete';
    
    $stmt = $bdd->prepare("UPDATE $table SET statut = ? WHERE id = ?");
    $stmt->execute([$statut, $id]);
    header("Location: valider_inscriptions.php?msg=Mise à jour réussie");
    exit();
}

// RÉCUPÉRATION DES DONNÉES
$entreps = $bdd->query("SELECT * FROM entrepreneures ORDER BY statut = 'En attente' DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
$invests = $bdd->query("SELECT * FROM investisseurs ORDER BY statut = 'En attente' DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration | Validations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .img-preview { width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd; }
        .section-header { background: #f8f9fa; padding: 15px; border-left: 5px solid #0d6efd; margin-top: 30px; margin-bottom: 20px; font-weight: bold; }
        .table { background: white; border-radius: 8px; overflow: hidden; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Validation des Inscriptions</h2>
        <a href="dashboard_admin.php" class="btn btn-outline-secondary btn-sm">Retour Dashboard</a>
    </div>

    <div class="section-header text-primary">
        <i class="bi bi-person-workspace me-2"></i> ENTREPRENEURES (Femmes)
    </div>
    <div class="card shadow-sm border-0 mb-5">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary text-white">
                    <tr>
                        <th>Profil</th>
                        <th>Nom & Prénom</th>
                        <th>Activité / Localité</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($entreps as $e): ?>
                    <tr>
                        <td><img src="uploads/<?= $e['photo_profil'] ?>" class="img-preview" onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'"></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars(($e['nom'] ?? '') . ' ' . ($e['prenom'] ?? '')) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($e['email']) ?></small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark"><?= htmlspecialchars($e['type_activite'] ?? 'N/A') ?></span><br>
                            <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($e['localite'] ?? 'N/A') ?></small>
                        </td>
                        <td>
                            <?php $s = strtolower($e['statut']); $badge = ($s == 'approuve') ? 'bg-success' : (($s == 'en attente') ? 'bg-warning text-dark' : 'bg-danger'); ?>
                            <span class="badge <?= $badge ?>"><?= ucfirst($s) ?></span>
                        </td>
                        <td>
                            <?php if($s == 'en attente'): ?>
                                <a href="valider_inscriptions.php?type=entrep&action=approuver&id=<?= $e['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i></a>
                                <a href="valider_inscriptions.php?type=entrep&action=rejeter&id=<?= $e['id'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-x"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-header text-success">
        <i class="bi bi-cash-stack me-2"></i> INVESTISSEURS (Partenaires)
    </div>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success text-white">
                    <tr>
                        <th>Profil</th>
                        <th>Nom Complet</th>
                        <th>Documents & RIB</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($invests as $i): ?>
                    <tr>
                        <td><img src="uploads/<?= $i['photo_profil'] ?>" class="img-preview" onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'"></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($i['nom_complet'] ?? 'Inconnu') ?></div>
                            <small class="text-muted"><?= htmlspecialchars($i['email']) ?></small>
                        </td>
                        <td>
                          <div class="d-flex gap-2 mb-1">
                              <a href="uploads/<?= $i['cni_recto'] ?>" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-1 small" style="font-size: 10px;">CNI</a>
    
                             <a href="uploads/<?= $i['preuve_activite'] ?>" target="_blank" class="btn btn-xs btn-outline-success py-0 px-1 small" style="font-size: 10px;">Preuve</a>
                        </div>
                            <small class="text-muted">RIB: <?= htmlspecialchars($i['compte_rib'] ?? 'N/A') ?></small>
                        </td>
                        <td>
                            <?php $s = strtolower($i['statut']); $badge = ($s == 'approuve') ? 'bg-success' : (($s == 'en attente') ? 'bg-warning text-dark' : 'bg-danger'); ?>
                            <span class="badge <?= $badge ?>"><?= ucfirst($s) ?></span>
                        </td>
                        <td>
                            <?php if($s == 'en attente'): ?>
                                <a href="valider_inscriptions.php?type=invest&action=approuver&id=<?= $i['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i></a>
                                <a href="valider_inscriptions.php?type=invest&action=rejeter&id=<?= $i['id'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-x"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sécurité : seulement entrepreneure connectée
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrepreneure') {
    header("Location: connexion.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Connexion BDD
$host = 'localhost'; 
$dbname = 'projet_femme'; 
$user = 'root'; 
$pass = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { 
    die('Erreur : ' . $e->getMessage()); 
}

try {

    // ✅ ON FILTRE PAR L’ID DE L’ENTREPRENEURE CONNECTÉE
    $sql = "SELECT p.*, e.nom, e.prenom, e.localite 
            FROM projets p 
            INNER JOIN entrepreneures e ON p.entrepreneure_id = e.id 
            WHERE p.entrepreneure_id = :id
            ORDER BY p.date_creation DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $user_id]);
    $projets = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Découvrir les Projets - Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .project-card { border: none; border-radius: 15px; overflow: hidden; transition: 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: #fff; }
        .project-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .img-container { height: 200px; background: #eee; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        .badge-localite { background: #fff3e0; color: #ff8200; border: 1px solid #ffe0b2; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="index.php">IVOIRE FÉMININ</a>
    </div>
</nav>
<div class="container mb-4">
    <a href="dashboard_entrepreneure.php" 
       class="btn btn-outline-secondary rounded-pill px-4">
        <i class="fas fa-arrow-left me-2"></i> Retour au Dashboard
    </a>
</div>
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Projets à soutenir</h1>
        <p class="text-muted">Investissez dans le talent des femmes de Côte d'Ivoire</p>
    </div>

    <div class="row">

<?php if (!empty($projets)): ?>

    <?php foreach ($projets as $p): ?>

        <div class="col-md-4 mb-4">
            <div class="card project-card h-100">

             <div class="img-container">
<?php
$img = "https://via.placeholder.com/400x250?text=Pas+d+image";

if (!empty($p['photo'])) {
    $chemin = __DIR__ . "/uploads/" . $p['photo'];

    if (file_exists($chemin)) {
        $img = "uploads/" . $p['photo'];
    }
}
?>
<img src="<?= $img ?>" alt="Image Projet">
</div>

                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge badge-localite text-dark">
                            <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                            <?= htmlspecialchars($p['localite'] ?? 'Non précisée'); ?>
                        </span>
                        <small class="text-muted">
                            <?= date('d/m/Y', strtotime($p['date_creation'])); ?>
                        </small>
                    </div>

                    <h5 class="card-title fw-bold text-dark">
                        <?= htmlspecialchars($p['titre']); ?>
                    </h5>

                    <p class="card-text text-muted small">
                        <?= htmlspecialchars(substr($p['description'], 0, 100)); ?>...
                    </p>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                            <?= strtoupper($p['nom'][0] . $p['prenom'][0]); ?>
                        </div>
                        <div>
                            <small class="d-block fw-bold">
                                <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']); ?>
                            </small>
                            <small class="text-muted">Entrepreneure</small>
                        </div>
                    </div>

                    <a href="details_projet.php?id=<?= $p['id']; ?>" 
                       class="btn btn-success w-100">
                       Découvrir le projet
                    </a>
                </div>

            </div>
        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="col-12 text-center py-5">
        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
        <p class="fs-5">Aucun projet n'est disponible pour le moment.</p>
    </div>

<?php endif; ?>

</div>
</div>

</body>
</html>
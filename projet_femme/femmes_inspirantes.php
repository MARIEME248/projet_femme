<?php
// 1. CONNEXION BDD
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

// 2. RÉCUPÉRATION DES FILTRES (Si l'utilisateur clique sur une catégorie)
$categorie = isset($_GET['cat']) ? $_GET['cat'] : null;

if ($categorie) {
    // Requête filtrée
    $query = $bdd->prepare("SELECT * FROM femmes_inspirantes WHERE categorie = ? ORDER BY id DESC");
    $query->execute([$categorie]);
} else {
    // Requête par défaut (Toutes)
   $query = $bdd->query("
    SELECT * FROM femmes_inspirantes
    ORDER BY 
    CASE 
        WHEN nom = 'Nassénéba Touré Diané' THEN 0
        ELSE 1
    END,
    id DESC
");
}
$inspirantes = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modèles de Réussite | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; }
        .hero-section { background: linear-gradient(135deg, #009E60 0%, #007a4a 100%); color: white; padding: 60px 0; }
        .card-inspirante { border: none; border-radius: 15px; overflow: hidden; transition: 0.3s; height: 100%; background: white; }
        .card-inspirante:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .img-container { height: 250px; overflow: hidden; }
        .img-container img { width: 100%; height: 100%; object-fit: cover;  transition: transform 0.4s ease;}
        .card-inspirante:hover img { transform: scale(1.05); }
        .btn-accueil-special {
    background-color: rgba(255, 255, 255, 0.2); /* Fond blanc semi-transparent */
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 50px;
    padding: 6px 15px;
    font-size: 0.85rem;
    backdrop-filter: blur(5px); /* Effet de flou moderne */
    transition: 0.3s;
    text-decoration: none;
}

.btn-accueil-special:hover {
    background-color: white;
    color: #009E60; /* Votre couleur verte */
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

    </style>
</head>
<body>

<section class="hero-section text-center position-relative">
    <div class="container">
        <div class="position-absolute top-0 end-0 mt-3 me-3">
            <a href="index.php" class="btn btn-accueil-special">
                <i class="bi bi-house-door"></i> Accueil
            </a>
        </div>
        
        <h1 class="fw-bold">Nos Modèles de Réussite</h1>
        <p class="lead">Découvrez les parcours inspirants des femmes qui font bouger la Côte d'Ivoire.</p>
    </div>
</section>

<div class="container my-5">
    <div class="d-flex justify-content-center gap-2 mb-5">
        <a href="femmes_inspirantes.php" class="btn btn-outline-success <?= !$categorie ? 'active' : '' ?>">Toutes</a>
        <a href="femmes_inspirantes.php?cat=Business" class="btn btn-outline-success <?= $categorie == 'Business' ? 'active' : '' ?>">Business</a>
        <a href="femmes_inspirantes.php?cat=Politique" class="btn btn-outline-success <?= $categorie == 'Politique' ? 'active' : '' ?>">Politique</a>
        <a href="femmes_inspirantes.php?cat=Culture" class="btn btn-outline-success <?= $categorie == 'Culture' ? 'active' : '' ?>">Culture</a>
    </div>

  <div class="row g-4">

<?php if (count($inspirantes) > 0): ?>

    <?php foreach ($inspirantes as $index => $f): ?>
        <div class="col-md-4">
            <div class="card card-inspirante shadow-sm h-100">

                <div class="img-container">
                    <?php
                   $img = "https://via.placeholder.com/400x250?text=Pas+d+image";

if (!empty($f['photo'])) {

    $cheminServeur = __DIR__ . "/uploads/" . $f['photo'];

    if (file_exists($cheminServeur)) {
        $img = "uploads/" . htmlspecialchars($f['photo']);
    }
}
                    ?>
                    <img src="<?= $img ?>" 
                         alt="<?= htmlspecialchars($f['nom']) ?>">
                </div>

                <div class="card-body p-4">

                    <!-- ⭐ Badge si premier élément -->
                    <?php if ($index === 0): ?>
                        <span class="badge bg-warning text-dark mb-2">
                            ⭐ À la Une
                        </span>
                    <?php endif; ?>

                    <span class="badge bg-success bg-opacity-10 text-success mb-2">
                        <?= htmlspecialchars($f['categorie']) ?>
                    </span>

                    <h5 class="fw-bold">
                        <?= htmlspecialchars($f['nom']) ?>
                    </h5>

                    <p class="text-muted small">
                        <?= substr(htmlspecialchars($f['histoire']), 0, 120) ?>...
                    </p>

                    <a href="detail_inspirante.php?id=<?= $f['id'] ?>" 
                       class="btn btn-link text-success p-0 fw-bold text-decoration-none">
                       Lire son parcours →
                    </a>

                </div>
            </div>
        </div>
    <?php endforeach; ?>

<?php else: ?>

    <div class="col-12 text-center py-5">
        <p class="text-muted">Aucun profil trouvé.</p>
    </div>

<?php endif; ?>

</div>
</body>
</html>
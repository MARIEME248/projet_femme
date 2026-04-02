<?php
// 1. CONNEXION À LA BASE DE DONNÉES (PDO)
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

// 2. RÉCUPÉRATION DE L'ID
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = $bdd->prepare("SELECT * FROM femmes_inspirantes WHERE id = ?");
    $query->execute([$id]);
    $f = $query->fetch(PDO::FETCH_ASSOC);

    if (!$f) { header("Location: femmes_inspirantes.php"); exit(); }
} else {
    header("Location: femmes_inspirantes.php"); exit();
}

// 3. LOGIQUE DU BOUTON RETOUR CORRIGÉE
if (isset($_GET['from']) && $_GET['from'] == 'admin') {
    // Cas : Consultation depuis l'espace Administration
    $url_retour = "admin.php"; 
    $texte_retour = "Retour au Tableau de Bord";
    $icone_retour = "bi-speedometer2"; // Icône de dashboard
} else {
    // Cas : Consultation depuis le site public
    $url_retour = "femmes_inspirantes.php"; 
    $texte_retour = "Retour aux modèles";
    $icone_retour = "bi-arrow-left"; // Icône de flèche retour
}

// 4. LOGIQUE DE L'IMAGE
$img_path = "uploads/inspirantes/" . htmlspecialchars($f['photo']);
if (!file_exists($img_path) || empty($f['photo'])) {
    $img_path = "uploads/" . htmlspecialchars($f['photo']);
    // Image de secours si rien n'existe
    if (!file_exists($img_path)) $img_path = "https://via.placeholder.com/600x800?text=Photo+non+disponible";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($f['nom']) ?> | Portrait Inspirant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary-green: #009E60; }
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        
        .btn-retour-custom {
            display: inline-flex;
            align-items: center;
            padding: 10px 25px;
            background-color: white;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .btn-retour-custom:hover {
            color: var(--primary-green);
            border-color: var(--primary-green);
            transform: translateX(-5px);
        }

        .profile-header { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none !important; }
        .profile-img { width: 100%; height: 100%; min-height: 550px; object-fit: cover; }
        .badge-cat { background-color: rgba(0, 158, 96, 0.1); color: var(--primary-green); font-weight: 600; padding: 8px 20px; border-radius: 50px; }
        .content-section { line-height: 1.8; font-size: 1.1rem; color: #475569; white-space: pre-wrap; position: relative; }
        .quote-icon { font-size: 3rem; color: var(--primary-green); opacity: 0.15; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="<?= $url_retour ?>" class="btn-retour-custom">
            <i class="bi <?= $icone_retour ?> me-2"></i> <?= $texte_retour ?>
        </a>
    </div>

    <div class="profile-header">
        <div class="row g-0">
            <div class="col-lg-5">
                <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($f['nom']) ?>" class="profile-img">
            </div>
            
            <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                <span class="badge-cat mb-3 d-inline-block"><?= htmlspecialchars($f['categorie']) ?></span>
                <h1 class="display-5 fw-bold text-dark mb-4"><?= htmlspecialchars($f['nom']) ?></h1>
                
                <div class="position-relative">
                    <i class="bi bi-quote quote-icon position-absolute top-0 start-0 translate-middle"></i>
                    <div class="content-section ps-4">
                        <?= nl2br(htmlspecialchars($f['histoire'])) ?>
                    </div>
                </div>

                <div class="mt-5">
                     </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
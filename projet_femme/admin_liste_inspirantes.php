<?php
session_start();

/* 1. Connexion à la base de données */
$host = 'localhost';
$dbname = 'projet_femme';
$user = 'root';
$pass = '';

try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

/* 2. Sécurité Admin */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: connexion.php');
    exit();
}

/* 3. Traitement de la Suppression */
if (isset($_GET['delete'])) {
    $id_del = intval($_GET['delete']);
    $stmt = $bdd->prepare("DELETE FROM femmes_inspirantes WHERE id = ?");
    $stmt->execute([$id_del]);
    header("Location: admin_liste_inspirantes.php?msg=Profil supprimé");
    exit();
}

/* 4. Traitement de l'Ajout */
if (isset($_POST['ajouter_inspirante'])) {
    $nom = $_POST['nom'];
    $cat = $_POST['categorie'];
    $histoire = $_POST['histoire'];
    $photo = "";

    if (!empty($_FILES['photo']['name'])) {
        $dossier = "uploads/inspirantes/";
        if (!is_dir($dossier)) mkdir($dossier, 0777, true);
        
        $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $nom_photo = time() . "_" . bin2hex(random_bytes(4)) . "." . $extension;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . $nom_photo)) {
            $photo = $nom_photo;
        }
    }

    $ins = $bdd->prepare("INSERT INTO femmes_inspirantes (nom, categorie, histoire, photo) VALUES (?, ?, ?, ?)");
    $ins->execute([$nom, $cat, $histoire, $photo]);
    $msg = "Success story publiée avec succès !";
}

/* 5. Récupération de la liste */
$liste = $bdd->query("SELECT * FROM femmes_inspirantes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inspirantes | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; height: 100vh; position: fixed; background: #1a2234; color: white; padding: 20px; }
        .main-content { margin-left: 260px; padding: 30px; }
        .nav-link { color: #94a3b8; padding: 12px; border-radius: 8px; text-decoration: none; display: block; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .card-table { background: white; border-radius: 15px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="text-success fw-bold mb-4">Ivoire Féminin</h5>
    <nav>
        <a href="admin.php" class="nav-link"><i class="bi bi-grid-1x2-fill me-2"></i> Vue d'ensemble</a>
        <a href="admin_liste_inspirantes.php" class="nav-link active"><i class="bi bi-stars me-2"></i> Inspirantes</a>
        <hr class="text-secondary">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Gestion des Femmes Inspirantes</h3>
        <button class="btn btn-dark rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-lg me-2"></i> Nouveau Profil
        </button>
    </div>

    <?php if(isset($msg) || isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <?= $msg ?? $_GET['msg'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card card-table overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Photo</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($f = $liste->fetch()): 
                    $img_path = "https://via.placeholder.com/100x100?text=Photo";
                    if (!empty($f['photo'])) {
                        $chemin1 = "uploads/inspirantes/" . $f['photo'];
                        $chemin2 = "uploads/" . $f['photo'];
                        if (file_exists($chemin1)) $img_path = $chemin1;
                        elseif (file_exists($chemin2)) $img_path = $chemin2;
                    }
                ?>
                <tr>
                    <td class="ps-4">
                        <div style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; border: 1px solid #dee2e6;">
                            <img src="<?= $img_path ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="Profil">
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark"><?= htmlspecialchars($f['nom']) ?></div>
                        <small class="text-muted">ID: #<?= $f['id'] ?></small>
                    </td>
                    <td>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                            <i class="bi bi-tag-fill me-1"></i> <?= htmlspecialchars($f['categorie']) ?>
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="detail_inspirante.php?id=<?= $f['id'] ?>&from=admin" 
                               class="btn btn-sm btn-light text-primary border shadow-sm" 
                               style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;"
                               title="Voir">
                                <i class="bi bi-eye-fill"></i>
                            </a>

                            <a href="modifier_inspirante.php?id=<?= $f['id'] ?>" 
                               class="btn btn-sm btn-light text-info border shadow-sm" 
                               style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;"
                               title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <a href="?delete=<?= $f['id'] ?>" 
                               class="btn btn-sm btn-light text-danger border shadow-sm" 
                               onclick="return confirm('Supprimer ce profil définitivement ?')"
                               style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;"
                               title="Supprimer">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0" method="POST" enctype="multipart/form-data">
            <div class="modal-header border-0">
                <h5 class="fw-bold">Ajouter une Success Story</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-0">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nom complet</label>
                    <input type="text" name="nom" class="form-control" placeholder="ex: Akissi Koffi" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Secteur</label>
                    <input type="text" name="categorie" class="form-control" placeholder="ex: Technologie" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Histoire / Parcours</label>
                    <textarea name="histoire" class="form-control" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Photo de profil</label>
                    <input type="file" name="photo" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" name="ajouter_inspirante" class="btn btn-success w-100 rounded-pill py-2">Publier le modèle</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
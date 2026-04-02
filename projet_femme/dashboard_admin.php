<?php
session_start();

// 1. CONNEXION BDD (Ajuste les paramètres si nécessaire)
$host = 'localhost'; $dbname = 'projet_femme'; $user = 'root'; $pass = '';
try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// 2. SÉCURITÉ
if (!isset($_SESSION['id_admin'])) { header('Location: connexion.php'); exit(); }

// 3. RÉCUPÉRATION DES STATS
$nb_femmes = $bdd->query("SELECT COUNT(*) FROM entrepreneures")->fetchColumn();
$nb_projets = $bdd->query("SELECT COUNT(*) FROM projets")->fetchColumn();
$nb_attente = $bdd->query("SELECT COUNT(*) FROM projets WHERE statut = 'En attente'")->fetchColumn();
$nb_inspirantes = $bdd->query("SELECT COUNT(*) FROM femmes_inspirantes")->fetchColumn();

// 4. DERNIERS PROJETS
$derniers_projets = $bdd->query("SELECT p.*, e.nom as nom_entre, e.email as email_entre 
                                FROM projets p 
                                LEFT JOIN entrepreneures e ON p.entrepreneure_id = e.id 
                                ORDER BY p.id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-bg: #1a2234; --body-bg: #f8fafc; }
        body { background-color: var(--body-bg); font-family: 'Inter', sans-serif; }
        .sidebar { width: 260px; height: 100vh; position: fixed; background: var(--sidebar-bg); color: #94a3b8; padding: 20px; }
        .main-content { margin-left: 260px; padding: 30px; }
        
        /* Style des cartes pour coller à tes images */
        .stat-card { background: white; border-radius: 16px; padding: 24px; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: 0.3s; }
        .icon-box { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .nav-link { color: #94a3b8; padding: 12px 15px; border-radius: 8px; margin-bottom: 5px; display: block; text-decoration: none; }
        .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .nav-link:hover { color: white; background: rgba(255,255,255,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <h5 class="text-success fw-bold mb-4">Ivoire Féminin</h5>
    <nav>
        <a href="admin_dashboard.php" class="nav-link active"><i class="bi bi-grid-1x2-fill me-2"></i> Vue d'ensemble</a>
        <a href="inscriptions.php" class="nav-link"><i class="bi bi-people me-2"></i> Inscriptions</a>
        <a href="projets.php" class="nav-link"><i class="bi bi-briefcase me-2"></i> Tous les projets</a>
        <a href="admin_liste_inspirantes.php" class="nav-link"><i class="bi bi-stars me-2"></i> Femmes Inspirantes</a>
        <hr>
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="stat-card mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold m-0">Bonjour, Administrateur 👋</h4>
            <p class="text-muted m-0">Tableau de bord de gestion centrale.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="admin_liste_inspirantes.php" class="btn btn-dark px-4 rounded-3 d-flex align-items-center">
                <i class="bi bi-plus-lg me-2"></i> Ajouter une inspirante
            </a>
            <a href="generer_pdf.php" class="btn btn-danger px-4 rounded-3 d-flex align-items-center">
                <i class="bi bi-file-earmark-pdf me-2"></i> Télécharger Rapport PDF
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-box bg-success bg-opacity-10 text-success me-3"><i class="bi bi-people"></i></div>
                <div><small class="text-muted d-block">Entrepreneures</small><h4 class="fw-bold m-0"><?= $nb_femmes ?></h4></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-box bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-clipboard-check"></i></div>
                <div><small class="text-muted d-block">Projets Totaux</small><h4 class="fw-bold m-0"><?= $nb_projets ?></h4></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center border-start border-warning border-4">
                <div class="icon-box bg-warning bg-opacity-10 text-warning me-3"><i class="bi bi-clock"></i></div>
                <div><small class="text-muted d-block">Projets en Attente</small><h4 class="fw-bold m-0"><?= $nb_attente ?></h4></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex align-items-center border-start border-info border-4">
                <div class="icon-box bg-info bg-opacity-10 text-info me-3"><i class="bi bi-stars"></i></div>
                <div><small class="text-muted d-block">Modèles Publiés</small><h4 class="fw-bold m-0"><?= $nb_inspirantes ?></h4></div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0">Dernières soumissions de projets</h5>
            <a href="projets.php" class="btn btn-sm btn-outline-success">Voir tout</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Entrepreneure</th>
                        <th>Titre du Projet</th>
                        <th>Statut</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = $derniers_projets->fetch()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-light text-success me-2 fw-bold" style="width:32px; height:32px; font-size:14px;">
                                    <?= substr($p['nom_entre'], 0, 1) ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($p['nom_entre']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($p['email_entre']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars($p['titre'] ?? 'AGRI_IA') ?></td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Approuvé</span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i> Examiner</button>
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
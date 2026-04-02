<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['type_compte'] != 'investisseur') {
    header("Location: connexion.php");
    exit;
}

$stmt = $pdo->query("SELECT p.titre, p.description, p.budget, e.nom 
                     FROM projets p 
                     JOIN entrepreneurs e ON p.entrepreneur_id = e.id
                     ORDER BY p.id DESC");
$projets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Projets disponibles</title>
</head>
<body>

<h2>Liste des projets</h2>

<?php foreach ($projets as $projet): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">
        <h3><?= htmlspecialchars($projet['titre']) ?></h3>
        <p><?= htmlspecialchars($projet['description']) ?></p>
        <p><strong>Budget :</strong> <?= htmlspecialchars($projet['budget']) ?></p>
        <p><em>Entrepreneure : <?= htmlspecialchars($projet['nom']) ?></em></p>
    </div>
<?php endforeach; ?>

<a href="dashboard_investisseur.php">Retour</a>

</body>
</html>

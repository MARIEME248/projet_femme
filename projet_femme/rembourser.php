<?php
// 1. Affichage des erreurs pour comprendre ce qui bloque
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// 2. Connexion à la base de données
// Vérifie bien que le nom de ta base est 'projet_femme'
try {
    $bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

// 3. Récupération de l'ID
$id_inv = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_inv <= 0) {
    die("Erreur : ID d'investissement invalide ou manquant.");
}

// 4. Récupération des infos (pour être sûr que l'investissement existe)
// J'adapte la requête selon tes tables : investissements (i) et projets (p)
try {
    $query = "SELECT i.*, p.titre 
              FROM investissements i 
              JOIN projets p ON i.id_projet = p.id 
              WHERE i.id_inv = ?";
    $stmt = $bdd->prepare($query);
    $stmt->execute([$id_inv]);
    $details = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$details) {
        die("Erreur : Aucun investissement trouvé avec l'ID " . $id_inv);
    }
} catch (Exception $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Effectuer un remboursement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 550px; border-radius: 15px; border: none;">
        <div class="card-header bg-dark text-white p-3" style="border-radius: 15px 15px 0 0;">
            <h5 class="mb-0"><i class="bi bi-bank me-2"></i> Remboursement</h5>
        </div>
        <div class="card-body p-4">
            <p class="text-muted">Projet concerné : <strong><?= htmlspecialchars($details['titre']) ?></strong></p>
            <hr>

            <form action="traiter_remboursement.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="id_investissement" value="<?= $id_inv ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">Montant versé (FCFA)</label>
                    <input type="number" name="montant" class="form-control form-control-lg" placeholder="Ex: 56700000" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Preuve du virement (Bordereau / Reçu)</label>
                    <input type="file" name="preuve_paiement" class="form-control" accept="image/*,.pdf" required>
                    <small class="text-muted italic">Format accepté : JPG, PNG ou PDF</small>
                </div>

                <button type="submit" class="btn btn-success w-100 btn-lg shadow-sm">
                    <i class="bi bi-check-circle me-2"></i> Envoyer le justificatif
                </button>
                
                <div class="text-center mt-3">
                    <a href="javascript:history.back()" class="text-muted text-decoration-none small">Retourner au tableau de bord</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
<?php
session_start();
require "config.php";

// 1. SÉCURITÉ : Investisseur connecté uniquement
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'investisseur'){
    header("Location: connexion.php");
    exit;
}

$id_projet = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_inv = $_SESSION['user_id'];

// Récupérer les infos du projet proprement
$stmt = $conn->prepare("SELECT * FROM projets WHERE id = ?");
$stmt->bind_param("i", $id_projet);
$stmt->execute();
$res = $stmt->get_result();
$projet = $res->fetch_assoc();

if(!$projet) { die("Projet introuvable."); }

$erreur = "";
$succes = "";

// Calcul du reste à financer
$reste_a_financer = $projet['montant_recherche'] - $projet['fonds_recoltes'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = intval($_POST['montant']);
    
    if ($montant <= 0) {
        $erreur = "Veuillez saisir un montant valide.";
    } elseif ($montant > $reste_a_financer && $reste_a_financer > 0) {
        $erreur = "Le montant dépasse le besoin restant (" . number_format($reste_a_financer, 0, ',', ' ') . " FCFA).";
    } else {
        // --- DÉBUT DE LA TRANSACTION ---
        $conn->begin_transaction();

        try {
            // A. Enregistrer l'investissement
            $sql_inv = $conn->prepare("INSERT INTO investissements (id_inv, id_projet, montant, date_investissement) VALUES (?, ?, ?, NOW())");
            $sql_inv->bind_param("iii", $id_inv, $id_projet, $montant);
            $sql_inv->execute();

            // B. Mettre à jour les fonds récoltés
            $sql_upd = $conn->prepare("UPDATE projets SET fonds_recoltes = fonds_recoltes + ? WHERE id = ?");
            $sql_upd->bind_param("ii", $montant, $id_projet);
            $sql_upd->execute();

            // C. Si tout est bon, on valide !
            $conn->commit();
            $succes = "Merci ! Votre investissement de " . number_format($montant, 0, ',', ' ') . " FCFA a été enregistré avec succès.";
            
        } catch (Exception $e) {
            // En cas d'erreur, on annule tout
            $conn->rollback();
            $erreur = "Une erreur est survenue lors de la transaction. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Investir - <?= htmlspecialchars($projet['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .invest-card { max-width: 500px; margin: 60px auto; border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: white; }
        .header-orange { background: #FF8200; color: white; border-radius: 20px 20px 0 0; padding: 20px; text-align: center; }
        .btn-confirm { background-color: #009E60; color: white; border: none; font-weight: bold; padding: 12px; transition: 0.3s; }
        .btn-confirm:hover { background-color: #007a4d; transform: scale(1.02); color: white; }
        .info-box { background: #fff9f2; border: 1px solid #ffe8cc; border-radius: 10px; padding: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card invest-card">
        <div class="header-orange">
            <h4 class="mb-0 fw-bold">Soutenir le projet</h4>
            <small class="opacity-75">Investissement Direct</small>
        </div>
        
        <div class="p-4">
            <?php if($succes): ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                    <h5 class="mt-3 fw-bold">Transaction Réussie</h5>
                    <p class="text-muted"><?= $succes ?></p>
                    <a href="projets_publics.php" class="btn btn-success rounded-pill px-4 mt-3">Voir d'autres projets</a>
                </div>
            <?php else: ?>
                
                <div class="info-box mb-4">
                    <p class="mb-1 small text-muted text-uppercase fw-bold">Projet sélectionné</p>
                    <h5 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($projet['titre']) ?></h5>
                    <hr>
                    <div class="d-flex justify-content-between small">
                        <span>Besoin restant :</span>
                        <span class="fw-bold"><?= number_format($reste_a_financer, 0, ',', ' ') ?> FCFA</span>
                    </div>
                </div>

                <?php if($erreur): ?> <div class="alert alert-danger small py-2"><i class="bi bi-exclamation-triangle"></i> <?= $erreur ?></div> <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Montant que vous souhaitez investir</label>
                        <div class="input-group">
                            <input type="number" name="montant" class="form-control form-control-lg border-end-0" 
                                   placeholder="Ex: 500000" max="<?= $reste_a_financer ?>" required>
                            <span class="input-group-text bg-white border-start-0 fw-bold text-muted">FCFA</span>
                        </div>
                        <div class="form-text mt-2">Ce montant sera ajouté aux fonds récoltés après validation.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-confirm btn-lg rounded-pill shadow-sm">
                            CONFIRMER L'ENGAGEMENT
                        </button>
                        <a href="details_projet.php?id=<?= $id_projet ?>" class="btn btn-link text-muted">Retourner au projet</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
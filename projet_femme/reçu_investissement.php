<?php
session_start();
require "config.php";

$id_inv_table = isset($_GET['id_inv']) ? intval($_GET['id_inv']) : 0;

// On récupère les détails de l'investissement validé uniquement
$sql = "SELECT i.*, p.titre as projet_titre, inv.nom_complet as inv_nom, inv.email as inv_email
        FROM investir i
        JOIN projets p ON i.projet_id = p.id
        JOIN investisseurs inv ON i.investisseur_id = inv.id
        WHERE i.id = ? AND i.statut_vir = 'valide'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_inv_table);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) { die("Reçu non disponible ou investissement non encore validé."); }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu Officiel - #<?= $data['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .recu-box { border: 2px solid #eee; padding: 40px; background: #fff; max-width: 800px; margin: 40px auto; position: relative; }
        .stamp { position: absolute; top: 40px; right: 40px; border: 4px double #28a745; color: #28a745; padding: 10px; transform: rotate(-15deg); font-weight: bold; text-transform: uppercase; }
        @media print { .no-print { display: none; } body { background: #fff; } }
    </style>
</head>
<body class="bg-light">

<div class="container text-center no-print mt-4">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Imprimer le reçu</button>
</div>

<div class="recu-box shadow-sm">
    <div class="stamp">Payé & Validé</div>
    
    <div class="row mb-5">
        <div class="col-6 text-start">
            <h4 class="fw-bold text-success">IVOIRE FÉMININ</h4>
            <small>Abidjan, Côte d'Ivoire<br>Plateau, Avenue Marchand</small>
        </div>
        <div class="col-6 text-end">
            <h5 class="fw-bold">REÇU D'INVESTISSEMENT</h5>
            <small>N° : <?= str_pad($data['id'], 6, "0", STR_PAD_LEFT) ?><br>Date : <?= date('d/m/Y', strtotime($data['date_invest'])) ?></small>
        </div>
    </div>

    <div class="mb-4">
        <p>Reçu de : <strong><?= htmlspecialchars($data['inv_nom']) ?></strong></p>
        <p>Email : <?= htmlspecialchars($data['inv_email']) ?></p>
    </div>

    <table class="table table-bordered">
        <thead class="bg-light">
            <tr>
                <th>Désignation du Projet</th>
                <th class="text-end">Montant Investi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Participation au projet : <strong><?= htmlspecialchars($data['projet_titre']) ?></strong></td>
                <td class="text-end fw-bold"><?= number_format($data['montant_investi'], 0, ',', ' ') ?> FCFA</td>
            </tr>
        </tbody>
    </table>

    <div class="mt-5 small text-muted">
        <p><strong>Référence de transaction :</strong> <?= htmlspecialchars($data['ref_vir']) ?></p>
        <p class="mt-4"><em>Ce document sert de preuve officielle d'investissement sur la plateforme Ivoire Féminin.</em></p>
    </div>
</div>

</body>
</html>
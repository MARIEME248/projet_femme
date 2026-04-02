<?php
session_start();
// Connexion à ta base
$bdd = new PDO("mysql:host=localhost;dbname=projet_femme;charset=utf8", "root", "");

// LOGIQUE DE VALIDATION
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] == 'valider') {
        $req = $bdd->prepare("UPDATE utilisateurs SET statut = 'valide' WHERE id = ?");
        $req->execute([$id]);
        $msg = "Compte validé avec succès !";
    } elseif ($_GET['action'] == 'supprimer') {
        $req = $bdd->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $req->execute([$id]);
        $msg = "Inscription rejetée et supprimée.";
    }
}

// On récupère les comptes en attente
$reponse = $bdd->query("SELECT * FROM utilisateurs WHERE statut = 'en_attente' ORDER BY id DESC");
?>

<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Nouvelles Inscriptions</h3>
        <?php if(isset($msg)) echo "<span class='badge bg-success'>$msg</span>"; ?>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive p-3">
            <table class="table align-middle">
                <thead class="text-secondary">
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $reponse->fetch()): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($user['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $user['role'] ?></span></td>
                        <td><?= date('d/m/Y', strtotime($user['date_inscription'])) ?></td>
                        <td class="text-end">
                            <a href="?action=valider&id=<?= $user['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                <i class="fas fa-check me-1"></i> Valider
                            </a>
                            <a href="?action=supprimer&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-2" onclick="return confirm('Supprimer cette demande ?')">
                                Rejeter
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if($reponse->rowCount() == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Aucune inscription en attente.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
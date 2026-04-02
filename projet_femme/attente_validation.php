<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription enregistrée | Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .success-card { max-width: 550px; border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .icon-box { width: 100px; height: 100px; background: #fff3f8; color: #d63384; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin: 0 auto 20px; font-size: 3rem; }
        .btn-home { background: #d63384; border: none; border-radius: 12px; padding: 12px 25px; font-weight: bold; transition: 0.3s; }
        .btn-home:hover { background: #b02a6b; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container text-center">
    <div class="card success-card mx-auto p-5">
        <div class="icon-box">
            <i class="bi bi-clock-history"></i>
        </div>
        
        <h2 class="fw-bold mb-3" style="color: #d63384;">Inscription réussie !</h2>
        <p class="text-muted lead mb-4">
            Merci de rejoindre la plateforme <strong>Ivoire Féminin</strong>.
        </p>
        
        <div class="text-start bg-light p-4 rounded-4 mb-4">
            <h6 class="fw-bold"><i class="bi bi-info-circle-fill me-2 text-primary"></i> Prochaines étapes :</h6>
            <ul class="small text-secondary mb-0 mt-2">
                <li class="mb-2">Le Ministère de la Femme analyse votre profil et vos pièces justificatives.</li>
                <li class="mb-2">Ce processus prend généralement <strong>24h à 48h</strong> ouvrées.</li>
                <li>Vous recevrez un accès complet dès que votre compte sera <strong>approuvé</strong>.</li>
            </ul>
        </div>

        <p class="small text-muted mb-4">Vous pouvez maintenant fermer cette page ou retourner à l'accueil.</p>
        
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="index.php" class="btn btn-home text-white">Retour à l'accueil</a>
            <a href="connexion.php" class="btn btn-outline-secondary rounded-pill px-4">Se connecter</a>
        </div>
    </div>
    
    <p class="mt-4 text-muted small">&copy; 2026 Ministère de la Femme, de la Famille et de l'Enfant.</p>
</div>

</body>
</html>
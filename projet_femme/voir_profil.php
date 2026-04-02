<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Projet - Ivoire Féminin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --ci-orange: #FF8200; --ci-green: #009E60; --ci-blue: #1a2a6c; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        
        .hero-profile { 
            background: linear-gradient(rgba(26, 42, 108, 0.8), rgba(26, 42, 108, 0.8)), url('https://images.unsplash.com/photo-1542601906990-b4d3fb773b09?auto=format&fit=crop&q=80&w=1200');
            background-size: cover; background-position: center; color: white; padding: 60px 0;
        }
        
        .profile-header-img {
            width: 180px; height: 180px; border-radius: 50%;
            border: 5px solid white; object-fit: cover; margin-top: -90px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .stat-card { border: none; border-radius: 15px; background: white; padding: 20px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .stat-value { font-size: 1.5rem; font-weight: bold; color: var(--ci-green); }
        
        .section-box { background: white; border-radius: 20px; padding: 30px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .section-title { color: var(--ci-blue); font-weight: bold; border-bottom: 3px solid var(--ci-orange); display: inline-block; margin-bottom: 20px; }
        
        .btn-investir { 
            background: var(--ci-orange); color: white; border: none; padding: 15px 30px; 
            font-weight: bold; border-radius: 50px; font-size: 1.2rem; transition: 0.3s;
        }
        .btn-investir:hover { background: #e67600; transform: scale(1.05); color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand" href="projets.php"><i class="fas fa-arrow-left me-2"></i> Retour aux projets</a>
        <img src="images/logo_ministere.png" alt="Logo" style="max-height: 50px;">
    </div>
</nav>

<div class="hero-profile text-center">
    <div class="container">
        <h1 class="fw-bold">Transformation de Noix de Cajou Bio</h1>
        <p class="lead"><i class="fas fa-map-marker-alt me-2"></i>Korhogo, Région du Poro</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400" class="profile-header-img" alt="Photo">
                <h3 class="mt-3 fw-bold">Awa COULIBALY</h3>
                <span class="badge bg-success px-3 py-2 rounded-pill">Identité Vérifiée par le Ministère</span>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="fas fa-seedling fa-2x mb-2 text-success"></i>
                        <div class="stat-value">5 Ans</div>
                        <div class="text-muted">Expérience</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="fas fa-users fa-2x mb-2 text-primary"></i>
                        <div class="stat-value">12 Femmes</div>
                        <div class="text-muted">Impact (Emplois)</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="fas fa-chart-line fa-2x mb-2 text-warning"></i>
                        <div class="stat-value">60%</div>
                        <div class="text-muted">Objectif de croissance</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="section-box">
                        <h4 class="section-title">À Propos du Projet</h4>
                        <p class="text-secondary" style="line-height: 1.8;">
                            Notre unité de transformation située à Korhogo collecte les noix de cajou auprès des coopératives locales. 
                            Nous produisons du beurre de cajou bio et des huiles pressées à froid pour le marché cosmétique international. 
                            Notre mission est double : valoriser les produits de notre terroir et offrir un emploi décent aux femmes de la région.
                        </p>
                    </div>

                    <div class="section-box">
                        <h4 class="section-title">Besoin d'Investissement</h4>
                        <p class="text-secondary">
                            Nous recherchons un partenaire financier pour l'acquisition d'une machine de conditionnement automatique et l'extension de notre espace de stockage.
                        </p>
                        <ul class="list-unstyled mt-3">
                            <li><i class="fas fa-check-circle text-success me-2"></i> Machine automatique : 5 000 000 FCFA</li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> Aménagement entrepôt : 2 500 000 FCFA</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="section-box text-center bg-light">
                        <h5 class="fw-bold mb-4">Soutenir Awa</h5>
                        <p class="small text-muted mb-4">En investissant, vous devenez partenaire officiel de ce projet certifié.</p>
                        <button class="btn btn-investir w-100 shadow">DEVENIR PARTENAIRE</button>
                        <hr>
                        <div class="d-flex justify-content-around">
                            <a href="#" class="text-primary"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="text-info"><i class="fab fa-twitter fa-lg"></i></a>
                            <a href="#" class="text-danger"><i class="fab fa-linkedin fa-lg"></i></a>
                        </div>
                    </div>

                    <div class="section-box border-0" style="background: #e9f7ef;">
                        <h6 class="fw-bold"><i class="fas fa-shield-alt text-success me-2"></i>Garantie IF</h6>
                        <p class="x-small mb-0" style="font-size: 0.8rem;">Ce profil a soumis l'ensemble des documents légaux requis (RCCM, CNI, RIB) vérifiés par nos services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-white py-4 border-top mt-5">
    <div class="container text-center">
        <p class="text-muted mb-0">© 2026 Ivoire Féminin - Plateforme de Valorisation</p>
    </div>
</footer>

</body>
</html>
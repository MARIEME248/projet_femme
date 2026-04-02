<?php
session_start();
require "config.php";

// 1. Connexion (compatibilité PDO/MySQLi)
if (isset($conn) && !isset($bdd)) { $bdd = $conn; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ivoire Féminin | Ministère de la Femme</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --ci-orange: #FF8200; 
            --ci-green: #009E60; 
            --ci-blue: #1a2a6c; 
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background-color: #ffffff; 
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* --- NAVBAR FIXE ET LOGO --- */
        .navbar { 
            border-top: 6px solid var(--ci-orange); 
            background-color: #ffffff !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            height: 160px; /* Hauteur bloquée pour éviter que le logo ne bouge */
            display: flex;
            align-items: center;
            z-index: 1000;
        }
        
        .navbar-brand img { 
            max-height: 150px; /* Taille maximale du logo */
            width: auto;
            transition: transform 0.3s ease;
        } 

        .navbar-brand img:hover {
            transform: scale(1.03);
        }
        
       .navbar .nav-link {
    color: #222 !important;   /* même couleur pour tous */
    font-weight: 600;
}

.navbar .nav-link:hover {
    color: #FF8200 !important;  /* orange au survol (optionnel) */
}

        /* --- HERO SECTION (IMAGE & TEXTE) --- */
     .hero-section {
    background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.45)), 
                url('uploads/entrepreneuriat feminin.jpg');
    background-size: cover;
    background-position: center 25%;
    height: 50vh;
    display: flex;
    align-items: center;
    color: white;
    text-align: center;
}

        /* Écriture diminuée et ombrée pour la visibilité */
        .hero-section h1 { 
            font-size: 2.2rem; 
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.9);
        }

        .hero-section p {
            font-size: 1.1rem;
            font-weight: 400;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.9);
            opacity: 1 !important;
        }

        /* --- SECTION MISSION --- */
        .mission-title {
            color: var(--ci-blue);
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 50px;
            position: relative;
        }

        .mission-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 5px;
            background: var(--ci-orange);
            margin: 15px auto;
        }

        .step-card { 
            border: 1px solid #f1f1f1;
            border-radius: 25px; 
            padding: 45px 30px; 
            transition: all 0.4s ease; 
            background: #fff; 
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }
        
        .step-card:hover { 
            transform: translateY(-12px); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: var(--ci-green);
        }
        
        .step-card i { 
            font-size: 3rem !important; 
            margin-bottom: 25px; 
            display: inline-block;
        }

        /* --- FOOTER --- */
        footer { 
            padding: 60px 0; 
            background: #fdfdfd; 
            border-top: 2px solid #f5f5f5; 
            margin-top: 60px;
        }
        
        .footer-line { 
            background: var(--ci-orange); 
            width: 60px; 
            height: 4px; 
            margin: 20px auto; 
            border: none; 
            opacity: 1; 
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="uploads/LOGO MFFE.jpg" alt="Logo MFFE">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link text-success" href="boutique.php">BOUTIQUE</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="femmes_inspirantes.php">INSPIRATIONS</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="projets_publics.php">PROJETS</a></li>
                <li class="nav-item ms-lg-3"><a class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-bold" href="connexion.php">CONNEXION</a></li>
                <li class="nav-item dropdown ms-lg-2">
                    <button class="btn btn-warning btn-sm px-4 rounded-pill text-white fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown" style="background-color: var(--ci-orange); border:none;">S'INSCRIRE</button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3">
                        <li><a class="dropdown-item py-2 fw-bold" href="inscription_entrepreneure.php"><i class="fas fa-female me-2 text-success"></i> Entrepreneure</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 fw-bold" href="inscription_investisseur.php"><i class="fas fa-briefcase me-2 text-primary"></i> Investisseur</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
     
<header class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1>L'Entrepreneuriat Féminin</h1>
                <p class="fw-semibold">Une force motrice pour le développement durable et l'émergence de la Côte d'Ivoire. Nous soutenons vos ambitions.</p>
            </div>
        </div>
    </div>
</header>

<section class="py-5 my-5">
    <div class="container text-center">
        <h2 class="mission-title">Notre Engagement</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="step-card">
                    <i class="fas fa-rocket text-success"></i>
                    <h4 class="fw-bold mb-3">Accompagnement</h4>
                    <p class="text-muted mb-0">Soutenir les femmes dans la structuration technique, juridique et administrative de leurs initiatives.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <i class="fas fa-hand-holding-usd text-warning"></i>
                    <h4 class="fw-bold mb-3">Financement</h4>
                    <p class="text-muted mb-0">Lever les barrières financières en facilitant l'accès aux investisseurs et aux fonds de garantie.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <i class="fas fa-bullhorn text-primary"></i>
                    <h4 class="fw-bold mb-3">Visibilité</h4>
                    <p class="text-muted mb-0">Promouvoir le génie féminin ivoirien à travers une plateforme digitale de mise en avant nationale.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-center">
    <div class="container">
        <h5 class="fw-bold mb-2" style="color: var(--ci-blue);">RÉPUBLIQUE DE CÔTE D'IVOIRE</h5>
        <p class="text-muted mb-3 fw-bold">Ministère de la Femme, de la Famille et de l'Enfant</p>
        <div class="footer-line"></div>
        <p class="text-secondary small mb-0">&copy; 2026 IVOIRE FÉMININ. Tous droits réservés. <br> Direction de l'Autonomisation Économique des Femmes.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
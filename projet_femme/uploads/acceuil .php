<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VALOR'ELLE | Plateforme Nationale</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
:root{
--ci-orange:#FF8200;
--ci-green:#009E49;
}

/* Bandeau drapeau */
.flag-bar{
display:flex;
height:6px;
}
.flag-bar div{flex:1;}
.orange{background:var(--ci-orange);}
.white{background:#fff;}
.green{background:var(--ci-green);}

/* Navbar */
.navbar{
background:white;
border-bottom:3px solid var(--ci-orange);
}

/* Hero */
.hero{
background:linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
url('uploads/entrepreneur.png') center/cover no-repeat;
height:90vh;
display:flex;
align-items:center;
text-align:center;
color:white;
}

.hero h1{
font-weight:700;
}

.btn-ci{
background:var(--ci-orange);
color:white;
border-radius:50px;
padding:12px 30px;
font-weight:600;
}
.btn-ci:hover{
background:#e67600;
}

.section-title{
color:var(--ci-green);
font-weight:bold;
}

.card-feature{
border:none;
border-radius:15px;
transition:0.3s;
}
.card-feature:hover{
transform:translateY(-10px);
box-shadow:0 15px 30px rgba(0,0,0,0.1);
}

.footer{
background:#111827;
color:white;
}

/* Animation douce */
.fade-in{
opacity:0;
transform:translateY(30px);
transition:all 1s ease;
}
.fade-in.show{
opacity:1;
transform:translateY(0);
}
</style>
</head>

<body>

<!-- DRAPEAU -->
<div class="flag-bar">
<div class="orange"></div>
<div class="white"></div>
<div class="green"></div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm py-3">
<div class="container">
<a class="navbar-brand d-flex align-items-center" href="#">
<img src="uploads/logo.ministere.png" height="55" class="me-3">
<span class="fw-bold fs-4">
Projet <span style="color:#FF8200;">Femme</span>
</span>
</a>

<div>
<a href="connexion.php" class="btn btn-outline-dark me-2">Connexion</a>
<a href="inscription.php" class="btn btn-ci">S'inscrire</a>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container fade-in">

<h1 class="display-4">
Plateforme Nationale de Valorisation  
des Femmes Entrepreneures 🇨🇮
</h1>

<p class="lead mt-4">
Une initiative du Ministère de la Femme, de la Famille et de l’Enfant
pour soutenir l’innovation, l’investissement et l’autonomisation économique.
</p>

<div class="mt-4">
<a href="inscription.php" class="btn btn-ci btn-lg me-3">
Créer un compte
</a>
<a href="connexion.php" class="btn btn-light btn-lg">
Se connecter
</a>
</div>

</div>
</section>

<!-- SECTION MISSIONS -->
<section class="py-5 bg-light">
<div class="container text-center fade-in">

<h2 class="section-title mb-5">Nos Missions</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card card-feature p-4 shadow-sm">
<i class="bi bi-graph-up-arrow display-5 text-warning"></i>
<h5 class="mt-3 fw-bold">Accès au financement</h5>
<p>Faciliter la mise en relation entre entrepreneures et investisseurs.</p>
</div>
</div>

<div class="col-md-4">
<div class="card card-feature p-4 shadow-sm">
<i class="bi bi-globe2 display-5 text-success"></i>
<h5 class="mt-3 fw-bold">Visibilité nationale</h5>
<p>Valoriser les projets féminins sur l’ensemble du territoire ivoirien.</p>
</div>
</div>

<div class="col-md-4">
<div class="card card-feature p-4 shadow-sm">
<i class="bi bi-shield-check display-5 text-primary"></i>
<h5 class="mt-3 fw-bold">Plateforme sécurisée</h5>
<p>Un espace fiable pour des collaborations transparentes.</p>
</div>
</div>

</div>
</div>
</section>

<!-- IMPACT -->
<section class="py-5">
<div class="container text-center fade-in">
<h2 class="section-title mb-4">Notre Impact</h2>

<div class="row">
<div class="col-md-4">
<h3 class="text-warning fw-bold">500+</h3>
<p>Entrepreneures inscrites</p>
</div>

<div class="col-md-4">
<h3 class="text-success fw-bold">150+</h3>
<p>Projets financés</p>
</div>

<div class="col-md-4">
<h3 class="text-warning fw-bold">15</h3>
<p>Régions couvertes</p>
</div>
</div>

</div>
</section>

<!-- FOOTER -->
<footer class="footer text-center py-4">
© 2026 - Ministère de la Femme, de la Famille et de l'Enfant  
République de Côte d'Ivoire 🇨🇮
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const elements = document.querySelectorAll('.fade-in');
const observer = new IntersectionObserver(entries => {
entries.forEach(entry=>{
if(entry.isIntersecting){
entry.target.classList.add('show');
}
});
});
elements.forEach(el=>observer.observe(el));
</script>

</body>
</html>

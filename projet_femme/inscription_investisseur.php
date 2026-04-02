<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Espace Investisseur - Ivoire Féminin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

:root{
--ci-orange:#FF8200;
--ci-green:#009E60;
--invest-blue:#1a2a6c;
}

body{
background-color:#f4f7f6;
font-family:'Segoe UI',sans-serif;
}

.ministere-header{
background-color:white;
padding:20px 0;
border-top:6px solid var(--ci-orange);
border-bottom:6px solid var(--ci-green);
box-shadow:0 4px 6px rgba(0,0,0,0.05);
}

.card-registration{
border:none;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,0.1);
border-top:10px solid var(--invest-blue);
margin-top:30px;
}

.section-title{
color:var(--invest-blue);
border-left:5px solid var(--ci-orange);
padding-left:15px;
margin-bottom:25px;
font-weight:bold;
text-transform:uppercase;
margin-top:20px;
}

.text-danger{
color:#eb2f06 !important;
font-weight:bold;
margin-left:3px;
}

.profile-upload{
position:relative;
width:120px;
height:120px;
margin:0 auto 30px;
}

.profile-preview{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:3px solid var(--invest-blue);
background:#eee;
}

.btn-upload{
position:absolute;
bottom:0;
right:0;
background:var(--ci-orange);
color:white;
border-radius:50%;
width:35px;
height:35px;
display:flex;
align-items:center;
justify-content:center;
cursor:pointer;
border:2px solid white;
}

</style>
</head>

<body>

<header class="ministere-header text-center">
<div class="container">
<h4 class="fw-bold mb-0" style="color:var(--invest-blue);">
IVOIRE FÉMININ - FORMULAIRE INVESTISSEUR
</h4>
</div>
</header>

<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card card-registration p-4 p-md-5">

<form action="traitement_investisseur.php" method="POST" enctype="multipart/form-data">

<div class="profile-upload">

<img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" id="previewInv" class="profile-preview">

<label for="photo_profil" class="btn-upload">
<i class="fas fa-camera"></i>
</label>

<input type="file" name="photo_profil" id="photo_profil" hidden onchange="previewInvImg(event)" required>

</div>

<h5 class="section-title">1. Connexion & Identité</h5>

<div class="row">

<div class="col-12 mb-3">
<label class="form-label">
Nom Complet / Nom entreprise <span class="text-danger">*</span>
</label>
<input type="text" name="nom_complet" class="form-control" required>
</div>

<div class="col-md-12 mb-3">
<label class="form-label">
Email <span class="text-danger">*</span>
</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">
Mot de passe <span class="text-danger">*</span>
</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">
Confirmer le mot de passe <span class="text-danger">*</span>
</label>
<input type="password" name="confirm_password" class="form-control" required>
</div>

<div class="col-md-12 mb-3">

<label class="form-label">
Téléphone <span class="text-danger">*</span>
</label>

<div class="input-group">

<select name="indicatif" id="indicatif" class="form-select" style="max-width:100px;" onchange="changerLongueurTelephone()" required>

<option value="CI">+225</option>
<option value="FR">+33</option>
<option value="SN">+221</option>
<option value="US">+1</option>

</select>

<input
type="text"
name="telephone"
id="telephone"
class="form-control"
placeholder="0708091011"
maxlength="10"
required
oninput="verifierTelephone()"
>

</div>

</div>

</div>

<h5 class="section-title">2. Documents & Justificatifs</h5>

<div class="row mb-3">

<div class="col-md-6 mb-3">
<label class="form-label">
Pièce d'identité (Recto) <span class="text-danger">*</span>
</label>
<input type="file" name="cni_inv" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">
Pièce d'identité (Verso) <span class="text-danger">*</span>
</label>
<input type="file" name="cni_verso" class="form-control" required>
</div>

<div class="col-md-12 mb-3">
<label class="form-label">
Preuve du type d'activité <span class="text-danger">*</span>
</label>
<input type="file" name="preuve_activite" class="form-control" required>
</div>

</div>

<h5 class="section-title">3. Informations Bancaires</h5>

<div class="mb-4">
<label class="form-label">
Numéro de Compte (RIB / IBAN) <span class="text-danger">*</span>
</label>

<input type="text" name="compte_bancaire" class="form-control" placeholder="Entrez votre RIB ou IBAN" required>

</div>
<h5 class="section-title">4. Engagement & Finalisation</h5>

<div class="mb-4">
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="terms" required>
        <label class="form-check-label small" for="terms">
            Je certifie l'exactitude des informations fournies et j'accepte d'être contacté par les services d'<b>Ivoire Féminin</b> pour la vérification de mon profil investisseur. <span class="text-danger">*</span>
        </label>
    </div>
    
    <div class="alert alert-info d-flex align-items-center" style="font-size: 0.85rem; border-radius: 10px; display: flex !important;">
        <i class="fas fa-info-circle me-2"></i>
        <div>
            Votre dossier sera soumis à une analyse de conformité sous 48h. Une fois validé, vous aurez accès au catalogue des projets féminins certifiés.
        </div>
    </div>
</div>
</div>

<button type="submit" class="btn btn-primary w-100 fw-bold py-3 shadow">
VALIDER MON INSCRIPTION
</button>

</form>

</div>
</div>
</div>
</div>

<script>

// aperçu image profil
function previewInvImg(event){

if(event.target.files.length>0){

var reader=new FileReader();

reader.onload=function(){
document.getElementById('previewInv').src=reader.result;
}

reader.readAsDataURL(event.target.files[0]);

}

}

// longueur numéro selon pays
const longueurTelephone={

"CI":10,
"SN":9,
"FR":9,
"US":10

};

// changer longueur si pays change
function changerLongueurTelephone(){

let pays=document.getElementById("indicatif").value;
let tel=document.getElementById("telephone");

if(longueurTelephone[pays]){

tel.maxLength=longueurTelephone[pays];
tel.value="";

}

}

// vérifier saisie
function verifierTelephone(){

let pays=document.getElementById("indicatif").value;
let tel=document.getElementById("telephone");

tel.value=tel.value.replace(/[^0-9]/g,'');

if(longueurTelephone[pays]){

if(tel.value.length>longueurTelephone[pays]){

tel.value=tel.value.slice(0,longueurTelephone[pays]);

}

}

}

</script>

</body>
</html>
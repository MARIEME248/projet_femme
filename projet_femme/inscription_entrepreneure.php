<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription Entrepreneure - Ivoire Féminin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

:root{
--ci-orange:#FF8200;
--ci-green:#009E60;
}

body{
background-color:#f4f7f6;
font-family:'Segoe UI',sans-serif;
}

.card-registration{
border:none;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,0.1);
border-top:10px solid var(--ci-green);
margin-top:20px;
}

.section-title{
color:var(--ci-green);
border-left:5px solid var(--ci-orange);
padding-left:15px;
margin:30px 0 20px 0;
font-weight:bold;
text-transform:uppercase;
}

.profile-preview{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:3px solid var(--ci-green);
background:#eee;
}

.required-star{
color:#e74c3c;
margin-left:3px;
}

</style>
</head>

<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-9">

<div class="card card-registration p-4 p-md-5">

<form action="traitement_entrepreneure.php" method="POST" enctype="multipart/form-data">

<div class="text-center mb-4">

<img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" id="preview" class="profile-preview mb-2">

<input type="file" name="photo_profil" class="form-control form-control-sm mx-auto" style="max-width:250px;" onchange="previewImage(event)">

<small class="text-muted d-block mt-1">Photo de profil (Optionnel)</small>

</div>

<h5 class="section-title">1. Informations Personnelles</h5>

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Nom<span class="required-star">*</span></label>
<input type="text" name="nom" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Prénoms<span class="required-star">*</span></label>
<input type="text" name="prenom" class="form-control" required>
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Email<span class="required-star">*</span></label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Mot de passe<span class="required-star">*</span></label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Confirmer mot de passe<span class="required-star">*</span></label>
<input type="password" name="confirm_password" class="form-control" required>
</div>

<div class="col-md-12 mb-3">

<label class="form-label">Téléphone<span class="required-star">*</span></label>

<div class="input-group">

<select name="indicatif" id="pays" class="form-select" style="max-width:100px;" onchange="changerLongueurTelephone()">
<option value="CI">+225</option>
<option value="SN">+221</option>
<option value="FR">+33</option>
</select>

<input
type="text"
name="telephone"
id="telephone"
class="form-control"
placeholder="Numéro de téléphone"
maxlength="10"
required
oninput="verifierTelephone()"
>

</div>

</div>
<div class="col-md-12 mb-3">
    <label class="form-label">Localité de résidence<span class="required-star">*</span></label>
    <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
        <select name="id_loc" id="select_localite" class="form-select" required onchange="gererAffichageAutre()">
            <option value="" selected disabled>Sélectionnez votre ville/quartier</option>
            <option value="1">Abidjan - Cocody</option>
            <option value="2">Abidjan - Plateau</option>
            <option value="3">Bouaké</option>
            <option value="autre">Autre (Précisez...)</option>
        </select>
    </div>
</div>

<div id="bloc_precision" class="col-md-12 mb-3" style="display: none;">
    <label class="form-label fw-bold" style="color: var(--ci-orange);">Précisez votre localité<span class="required-star">*</span></label>
    <input 
        type="text" 
        name="autre_localite_nom" 
        id="input_autre" 
        class="form-control" 
        placeholder="Ex: Korhogo, Quartier résidentiel..." 
        style="border: 2px solid var(--ci-orange);"
    >
    <small class="text-muted">Indiquez votre ville ou commune si elle n'est pas dans la liste.</small>
</div>

</div>

<h5 class="section-title">2. Preuve d'identite</h5>

<div class="row">

<div class="col-md-12 mb-3">
<label class="form-label">Numéro de la pièce (CNI/Passeport)<span class="required-star">*</span></label>
<input type="text" name="numero_cni" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Recto de la pièce<span class="required-star">*</span></label>
<input type="file" name="cni_recto" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Verso de la pièce<span class="required-star">*</span></label>
<input type="file" name="cni_verso" class="form-control" required>
</div>

</div>
<h5 class="section-title">3. Informations Bancaires</h5>

<div class="row">

<div class="col-md-12 mb-3">
<label class="form-label">
Numéro de compte bancaire <span class="required-star">*</span>
</label>

<input 
type="text"
name="compte_bancaire"
class="form-control"
placeholder="Ex : IBAN ou RIB "
required
>

</div>

</div>
<p class="text-muted small"><span class="required-star">*</span> Champs obligatoires</p>

<button type="submit" class="btn btn-success w-100 mt-4 py-3 fw-bold shadow">
VALIDER MON INSCRIPTION
</button>

</form>

</div>
</div>
</div>
</div>

<script>

// aperçu photo
function previewImage(event){

var reader=new FileReader();

reader.onload=function(){

var output=document.getElementById('preview');

output.src=reader.result;

};

reader.readAsDataURL(event.target.files[0]);

}

// longueur selon pays
const longueurTelephone={

"CI":10,
"SN":9,
"FR":9

};

// changer longueur quand pays change
function changerLongueurTelephone(){

let pays=document.getElementById("pays").value;

let tel=document.getElementById("telephone");

if(longueurTelephone[pays]){

tel.maxLength=longueurTelephone[pays];

tel.value="";

}

}

// vérification en direct
function verifierTelephone(){

let pays=document.getElementById("pays").value;

let tel=document.getElementById("telephone");

tel.value=tel.value.replace(/[^0-9]/g,'');

if(longueurTelephone[pays]){

if(tel.value.length>longueurTelephone[pays]){

tel.value=tel.value.slice(0,longueurTelephone[pays]);

}

}

}
function gererAffichageAutre() {
    // 1. On récupère le menu et le champ à afficher
    const select = document.getElementById("select_localite");
    const blocPrecision = document.getElementById("bloc_precision");
    const inputAutre = document.getElementById("input_autre");

    // 2. Si la valeur choisie est "autre"
    if (select.value === "autre") {
        blocPrecision.style.display = "block"; // On montre l'espace pour écrire
        inputAutre.required = true;           // On le rend obligatoire
        inputAutre.focus();                   // On place le curseur dedans directement
    } else {
        blocPrecision.style.display = "none";  // On cache l'espace
        inputAutre.required = false;          // Il n'est plus obligatoire
        inputAutre.value = "";                // On efface ce qui a été écrit
    }
}
</script>

</body>
</html>
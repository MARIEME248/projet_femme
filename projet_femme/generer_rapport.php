<?php
date_default_timezone_set('Africa/Abidjan');
// 1. Inclusion des bibliothèques
require('fpdf/fpdf.php');
require('config.php');

// 2. Définition de la structure du PDF
class PDF extends FPDF {
    // En-tête
    function Header() {
        // Logo réduit à 15mm pour plus de discrétion
        $logo = 'uploads/logo.ministere.png';
        if (file_exists($logo)) {
            @$this->Image($logo, 10, 8, 15); 
        }

        $this->SetFont('Arial', 'B', 15);
        $this->SetTextColor(0, 158, 96); // Vert Ivoire Féminin
        $this->Cell(0, 10, utf8_decode('IVOIRE FÉMININ - RAPPORT ADMINISTRATEUR'), 0, 1, 'C');
        
        $this->SetFont('Arial', 'I', 10);
        $this->SetTextColor(128);
        $this->Cell(0, 8, utf8_decode('Date du rapport : ') . date('d/m/Y H:i'), 0, 1, 'C');
        $this->Ln(5);
        
        $this->SetDrawColor(0, 158, 96);
        $this->Line(10, 32, 200, 32);
        $this->Ln(10);
    }

    // Pied de page
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    // Fonction de tableau générique (réutilisable)
    function ElegantTable($header, $data, $widths) {
        $this->SetFillColor(0, 158, 96);
        $this->SetTextColor(255);
        $this->SetDrawColor(0, 80, 0);
        $this->SetLineWidth(.3);
        $this->SetFont('Arial', 'B', 10);
        
        for($i=0; $i<count($header); $i++) {
            $this->Cell($widths[$i], 7, utf8_decode($header[$i]), 1, 0, 'C', true);
        }
        $this->Ln();
        
        $this->SetFillColor(245, 245, 245);
        $this->SetTextColor(0);
        $this->SetFont('Arial', '', 9);
        
        $fill = false;
        foreach($data as $row) {
            for($i=0; $i<count($row); $i++){
                $align = ($i == count($row)-1 && is_numeric(str_replace(' ', '', $row[$i]))) ? 'R' : 'L';
                $text = (is_numeric(str_replace(' ', '', $row[$i])) && $i > 0) ? number_format($row[$i], 0, ',', ' ') . ' FCFA' : $row[$i];
                $this->Cell($widths[$i], 6, utf8_decode($text), 'LR', 0, $align, $fill);
            }
            $this->Ln();
            $fill = !$fill;
        }
        $this->Cell(array_sum($widths), 0, '', 'T');
        $this->Ln(10);
    }
}

// --- 3. RÉCUPÉRATION DES DONNÉES ---

// Stats globales
$count_p = $conn->query("SELECT COUNT(*) as total FROM projets")->fetch_assoc()['total'] ?? 0;
$count_e = $conn->query("SELECT COUNT(*) as total FROM entrepreneures")->fetch_assoc()['total'] ?? 0;
$count_insp = $conn->query("SELECT COUNT(*) as total FROM femmes_inspirantes")->fetch_assoc()['total'] ?? 0;
$total_inv = $conn->query("SELECT SUM(montant) as total FROM investissements WHERE statut='valide'")->fetch_assoc()['total'] ?? 0;

// Liste des projets
$data_projets = array();
$res_p = $conn->query("SELECT titre, cout_projet FROM projets ORDER BY id DESC LIMIT 10");
while($row = $res_p->fetch_assoc()) {
    $data_projets[] = array($row['titre'], $row['cout_projet']);
}

// Liste des Inspirantes (NOUVEAU)
$data_inspirantes = array();
$res_i = $conn->query("SELECT nom, categorie FROM femmes_inspirantes ORDER BY id DESC LIMIT 10");
while($row = $res_i->fetch_assoc()) {
    $data_inspirantes[] = array($row['nom'], $row['categorie']);
}

// --- 4. GÉNÉRATION DU PDF ---
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Section 1 : Chiffres clés
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode("1. Résumé des indicateurs"), 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 7, utf8_decode("- Projets enregistrés : " . $count_p), 0, 1);
$pdf->Cell(0, 7, utf8_decode("- Entrepreneures inscrites : " . $count_e), 0, 1);
$pdf->Cell(0, 7, utf8_decode("- Success stories (Inspirantes) : " . $count_insp), 0, 1);
$pdf->Cell(0, 7, utf8_decode("- Total des investissements : " . number_format($total_inv, 0, ',', ' ') . " FCFA"), 0, 1);
$pdf->Ln(5);

// Section 2 : Tableau des projets
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode("2. Derniers projets soumis"), 0, 1);
if (!empty($data_projets)) {
    $pdf->ElegantTable(array('Titre du Projet', 'Budget Prévu'), $data_projets, array(130, 60));
}

// Section 3 : Tableau des Inspirantes (NOUVEAU)
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode("3. Derniers profils de Femmes Inspirantes"), 0, 1);
if (!empty($data_inspirantes)) {
    $pdf->ElegantTable(array('Nom de la Femme Inspirante', 'Secteur d\'activité'), $data_inspirantes, array(100, 90));
} else {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 10, utf8_decode("Aucun profil inspirant enregistré."), 0, 1);
}

// 5. Envoi au navigateur
$pdf->Output('I', 'Rapport_Ivoire_Feminin.pdf');
?>
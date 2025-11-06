<?php
require('../fpdf/fpdf.php');

$pdf=new FPDF();
$pdf->AddPage();
$pdf->setFont('Arial', 'B',16);
//$pdf->Cell(40,10, 'Attestation de demande de conger !');//
$pdf->Output();
?> 







<!DOCTYPE html>
<html>
    <head>
        <title>LAC</title>
</head>
<body>
    <h1> Lettre d'autorisation de congés</h1>
    <p>Cher employé</p>


    <p> Je soussigne(é) [Directeur de la GRH] de la société SOMAIR,autorise la présente
        demande de congés à Mr/Mme/Mlle [Nom de l'agent] pour une période de:</p>


        <p>Date départ:[Date départ]</p>
        <p>Date Retour:[Date Retour]</p>
         

 <p>Le Directeur</p>
    
 <button onclick="window.print()">Imprimer</button>

</body>
</html>
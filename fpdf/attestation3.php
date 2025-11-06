<?php
require('../fpdf/fpdf.php');
class PDF extends FPDF
{
    //EN TETE
    function header()
    {
        //logo
        $this->Image('../image-boss/maison-uranuim.jpg',10,6,30);
        //POLICE ARIAL GRAS
        $this->setFont('Arial','B', 15);
        //decalage
        $this->cell(80);
        //TITRE
        
        $this->cell(30,10, 'Niamey,le',30,30,'C');
        //SAUT DE LIGNE
        $this->Ln(20);
    }
    //PIED DE PAGE
    function Footer()
    {
        //position
        $this->setY(-15);
        //POLIC
        $this->setFont('Arial','I',8);
        //NUPERO DE PAGE
        $this->cell(0,10,'page'.$this->pageNo().'/{nb}',0,0,'C');
    }
}
 
 ?>

<?php 
include_once 'connexion_bdd.php';
class inscription{
        private $Nom;
        private $Prenom;
        private $Genre;
        private $Email;
        private $Telephone;
        private $Poste;
        private $Niveauetude;
        private $CV;
        private $LettreMotivation;
        private $bdd;
	
	public function __construct($Nom, $Prenom,  $Genre, $Email, $Telephone, $Poste, $Niveauetude, $CV, $LettreMotivation){
            $this->Nom=$Nom;
            $this->Prenom=$Prenom;
            $this->Genre=$Genre;
            $this->Email=$Email;
            $this->Telephone=$Telephone;
            $this->Poste=$Poste;
            $this->Niveauetude=$Niveauetude;
            $this->CV=$CV;
            $this->LettreMotivation=$LettreMotivation;
            $this->bdd=bdd();

		
	}
	public function ajout(){
		$sql='INSERT INTO recrutement(Nom, Prenom,  Genre, Email, Telephone, Poste, Niveauetude, CV, LettreMotivation) VALUE (:Nom,:Prenom,:Genre,:Email,:Telephone,:Poste,:Niveauetude,:CV,:LettreMotivation)';
		$requete=$this->bdd->prepare($sql);
		$requete->execute(array(
                'Nom'=>$this->Nom, 
                'Prenom'=>$this->Prenom, 
                'Genre'=>$this->Genre, 
                'Email'=>$this->Email, 
                'Telephone'=>$this->Telephone,
                'Poste'=>$this->Poste,
                'Niveauetude'=>$this->Niveauetude,
                'CV'=>$this->CV,
                'LettreMotivation'=>$this->LettreMotivation
		));
		return 1;
	}
}
?>
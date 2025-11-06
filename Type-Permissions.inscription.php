<?php 
include_once 'connexion_bdd.php';
class inscription{
        private $NombreJoursAutorise;
        private $DateDepart;
        private $DateRetour;
        private $Motif;
        private $Nature;
        private $bdd;
	
	public function __construct($NombreJoursAutorise, $DateDepart, $DateRetour, $Motif, $Nature){
	    $this->NombreJoursAutorise=$NombreJoursAutorise;
            $this->DateDepart=$DateDepart;
            $this->DateRetour=$DateRetour;
            $this->Motif=$Motif;
            $this->Nature=$Nature;
            $this->bdd=bdd();

		
	}
	public function ajout(){
		$sql='INSERT INTO typepermission(NombreJoursAutorise, DateDepart, DateRetour, Motif, Nature) VALUES (:NombreJoursAutorise,:DateDepart,:DateRetour,:Motif,:Nature)';
		$requete=$this->bdd->prepare($sql);
		$requete->execute(array(
	        'NombreJoursAutorise'=>$this->NombreJoursAutorise, 
                'DateDepart'=>$this->DateDepart,  
                'DateRetour'=>$this->DateRetour, 
                'Motif'=>$this->Motif,
                'Nature'=>$this->Nature
        	));
		return 1;
	}
}
?>

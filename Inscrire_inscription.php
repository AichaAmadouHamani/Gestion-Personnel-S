<?php 
include_once 'connexion_bdd.php';
class inscription{
        private $Nom;
        private $Email;
        private $Mdp;
        private $Roles;
        private $bdd;
	
	public function __construct($Nom, $Email, $Mdp, $Roles){
	        $this->Nom=$Nom;
            $this->Email=$Email;
            $this->Mdp=$Mdp;
            $this->Roles=$Roles;
            $this->bdd=bdd();

		
	}
	public function ajout(){
		$sql='INSERT INTO utilisateurs (Nom,Email, Mdp, Roles) VALUES (:Nom,:Email,:Mdp,:Roles)';
		$requete=$this->bdd->prepare($sql);
		$requete->execute(array(
                'Nom'=>$this->Nom, 
	        'Email'=>$this->Email, 
                'Mdp'=>$this->Mdp,  
                'Roles'=>$this->Roles
                
		));
		return 1;
	}
}
?>
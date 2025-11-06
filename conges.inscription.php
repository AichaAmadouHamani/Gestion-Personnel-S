<?php 
include_once 'connexion_bdd.php';
class inscription{
        private $id_agents;
        private $Libelle;
        private $DateDepart;
        private $DateDernierRetout;
        private $DateRetour;
        private $NombreJoursAutorise;
        private $bdd;
	
	public function __construct($id_agents, $Libelle, $DateDepart, $DateDernierRetout, $DateRetour, $NombreJoursAutorise){
	        $this->id_agents=$id_agents;
            $this->Libelle=$Libelle;
            $this->DateDepart=$DateDepart;
            $this->DateDernierRetout=$DateDernierRetout;
            $this->DateRetour=$DateRetour;
            $this->NombreJoursAutorise=$NombreJoursAutorise;
            $this->bdd=bdd();

		
	}
	public function ajout(){
		$sql='INSERT INTO conges(id_agents,Libelle, DateDepart, DateDernierRetout, DateRetour, NombreJoursAutorise) VALUE (:id_agents,:Libelle,:DateDepart,:DateDernierRetout,:DateRetour,:NombreJoursAutorise)';
		$requete=$this->bdd->prepare($sql);
		$requete->execute(array(
                'id_agents'=>$this->id_agents, 
	        'Libelle'=>$this->Libelle, 
                'DateDepart'=>$this->DateDepart,  
                'DateDernierRetout'=>$this->DateDernierRetout, 
                'DateRetour'=>$this->DateRetour,
                'NombreJoursAutorise'=>$this->NombreJoursAutorise
		));
		return 1;
	}
}
?>
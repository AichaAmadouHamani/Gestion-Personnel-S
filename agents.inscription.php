<?php 
include_once 'connexion_bdd.php';
class inscription{
        private $Codecategorie;
        private $IDservice;
        private $Matriculeagent;
        private $Nom;
        private $Prenom;
        private $DateNaissance;
        private $LieuNaissance;
        private $Nationalte;
        private $Civilite;
        private $Sexe;
        private $NombreEnfants;
        private $DateEmbouche;
        private $Adresse;
        private $Email;
        private $Telephone;
        private $Fonction;
        private $Division;
        private $Section;
        private $DateObtentionEchelons;
        private $mdp;
        private $bdd;
	
	public function __construct( $Codecategorie, $IDservice,$Matriculeagent, $Nom, $Prenom, $DateNaissance, $LieuNaissance,$Nationalte, $Civilite, $Sexe,$NombreEnfants,$DateEmbouche,$Adresse,$Email,$Telephone,$Fonction,$Division,$Section,$DateObtentionEchelons,$mdp){
                
                $this->Codecategorie=$Codecategorie;
            $this->IDservice=$IDservice;
            $this->Matriculeagent=$Matriculeagent;
            $this->Nom=$Nom;
            $this->Prenom=$Prenom;
            $this->DateNaissance=$DateNaissance;
            $this->LieuNaissance=$LieuNaissance;
            $this->Nationalte=$Nationalte;
            $this->Civilite=$Civilite;
            $this->Sexe=$Sexe;
            $this->NombreEnfants=$NombreEnfants;
            $this->DateEmbouche=$DateEmbouche;
            $this->Adresse=$Adresse;
            $this->Email=$Email;
            $this->Telephone=$Telephone;
            $this->Fonction=$Fonction;
            $this->Division=$Division;
            $this->Section=$Section;
        $this->DateObtentionEchelons=$DateObtentionEchelons;
            $this->mdp=$mdp;
            $this->bdd=bdd();

		
	}
	public function ajout(){
		$sql='INSERT INTO agents(Codecategorie, IDservice,Matriculeagent, Nom, Prenom, DateNaissance, LieuNaissance, Nationalte, Civilite, Sexe,NombreEnfants,DateEmbouche,Adresse,Email,Telephone,Fonction,Division,Section,DateObtentionEchelons,mdp ) VALUE ( :Codecategorie, :IDservice,:Matriculeagent,:Nom,:Prenom, :DateNaissance,:LieuNaissance, :Nationalte, :Civilite, :Sexe,:NombreEnfants,:DateEmbouche,:Adresse,:Email,:Telephone,:Fonction,:Division,:Section,:DateObtentionEchelons,:mdp )';
		$requete=$this->bdd->prepare($sql);
		$requete->execute(array(
                
		'Codecategorie'=>$this->Codecategorie, 
                'IDservice'=>$this->IDservice, 
                'Matriculeagent'=>$this->Matriculeagent,
                'Nom'=>$this->Nom, 
                'Prenom'=>$this->Prenom, 
                'DateNaissance'=>$this->DateNaissance, 
                'LieuNaissance'=>$this->LieuNaissance, 
                'Nationalte'=>$this->Nationalte, 
                'Civilite'=>$this->Civilite,
                'Sexe'=>$this->Sexe,
                'NombreEnfants'=>$this->NombreEnfants,
                'DateEmbouche'=>$this->DateEmbouche,
                'Adresse'=>$this->Adresse,
                'Email'=>$this->Email,
                'Telephone'=>$this->Telephone,
                'Fonction'=>$this->Fonction,
                'Division'=>$this->Division,
                'Section'=>$this->Section,
                'DateObtentionEchelons'=>$this->DateObtentionEchelons,
                'mdp'=>$this->mdp

		));
		return 1;
	}
    //modifier use 
        public function modifUser($id_user){
                $sql_req = 'UPDATE agents 
                SET  Codecategorie=:Codecategorie,IDservice=:IDservice, Nom =:Nom, Prenom=:Prenom, DateNaissance=:DateNaissance, LieuNaissance=:LieuNaissance, Nationalte=:Nationalte, Civilite=:Civilite, Sexe=:Sexe, NombreEnfants=:NombreEnfants, DateEmbouche=:DateEmbouche, Adresse=:Adresse, Email=:Email, Telephone=:Telephone, Fonction=:Fonction, Division=:Divison, Section=:Section, DateObtentionEchelons=:DateObtentionEchelons, mdp=:mdp, WHERE Matriculeagent=id';
                 $requet = $this->bdd->prepare($sql_req);
                 $requet->execute( array(
                        'Matriculeagent'=>$this->Matriculeagent,
                        'Codecategorie'=>$this->Codecategorie, 
                        'IDservice'=>$this->IDservice, 
                        'Nom'=>$this->Nom, 
                        'Prenom'=>$this->Prenom, 
                        'DateNaissance'=>$this->DateNaissance, 
                        'LieuNaissance'=>$this->LieuNaissance, 
                        'Nationalte'=>$this->Nationalte, 
                        'Civilite'=>$this->Civilite,
                        'Sexe'=>$this->Sexe,
                        'NombreEnfants'=>$this->NombreEnfants,
                        'DateEmbouche'=>$this->DateEmbouche,
                        'Adresse'=>$this->Adresse,
                        'Email'=>$this->Email,
                        'Telephone'=>$this->Telephone,
                        'Fonction'=>$this->Fonction,
                        'Division'=>$this->Division,
                        'Section'=>$this->Section,
                        'DateObtentionEchelons'=>$this->DateObtentionEchelons,
                        'mdp'=>$this->mdp,
                        'id'=>$id_user
                 ));
                 return 1;
            }
            
            public function getUser($id){
                $sql = 'SELECT * FROM agents WHERE Matriculeagent = :id';
                $requete = $this->bdd->prepare($sql);
                $requete->execute(array('id'=> $id));
                if ($result = $requete->fetch()) {
                    $value = array('Matriculeagent' => $result['Matriculeagent'],
                                    'Codecategorie' => $result['Codecategorie'],
                                    'IDservice' => $result['IDservice'],
                                    'Nom' => $result['Nom'],
                                    'Prenom' => $result['Prenom'],
                                    'DateNaissance' => $result['DateNaissance'],
                                    'LieuNaissance' => $result['LieuNaissance'],
                                    'Nationalte' => $result['Nationalte'],
                                    'Civilite' => $result['Civilite'],
                                    'Sexe' => $result['Sexe'],
                                    'NombreEnfants' => $result['NombreEnfants'],
                                    'DateEmbouche' => $result['DateEmbouche'],
                                    'Adresse' => $result['Adresse'],
                                    'Email' => $result['Email'],
                                    'Telephone' => $result['Telephone'],
                                    'Fonction' => $result['Fonction'],
                                    'Division' => $result['Division'],
                                    'Section' => $result['Section'],
                                    'DateObtentionEchelons' => $result['DateObtentionEchelons'],
                                    'mdp' => $result['mdp']
                                    

                                 );
                    return $value;
                }
        }
    }
        ?>
        
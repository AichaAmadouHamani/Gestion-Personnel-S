<?php 
    include_once 'connexion_bdd.php';

    class inscription    {
       // private $Matriculeagent;
        private $Codecategorie;
        private $IDservice;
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
    

        public function __construct( $Codecategorie, $IDservice, $Nom, $Prenom, $DateNaissance, $LieuNaissance,$Nationalte, $Civilite, $Sexe,$NombreEnfants,$DateEmbouche,$Adresse,$Email,$Telephone,$Fonction,$Division,$Section,$DateObtentionEchelons,$mdp)
        {
            //$this->Matriculeagent =$Matriculeagent;
            $this->Codecategorie =$Codecategorie;
            $this->IDservice=$IDservice;
            $this->Nom =$Nom;
            $this->Prenom =$Prenom;
            $this->DateNaissance =$DateNaissance;
            $this->LieuNaissance =$LieuNaissance;
            $this->Nationalte= $Nationalte;
            $this->Civilite= $Civilite;
            $this->Sexe= $Sexe;
            $this->NombreEnfants= $NombreEnfants;
            $this->DateEmbouche= $DateEmbouche;
            $this->Adresse= $Adresse;
            $this->Email= $Email;
            $this->Telephone= $Telephone;
            $this->Fonction= $Fonction;
            $this->Division= $Division;
            $this->Section= $Section;
            $this->DateObtentionEchelons= $DateObtentionEchelons;
            $this->mdp= $mdp;
            
            $this->bdd = bdd();
        }

        public function verif($url=null){
            if ($url!=null) {
                if (!empty($this->Codecategorie) && !empty($this->IDservice) && !empty($this->Nom) && !empty($this->Prenom) && !empty($this->DateNaissance) && !empty($this->LieuNaissance) && !empty($this->Nationalte) && !empty($this->Civilite) && !empty($this->Sexe) && !empty($this->NombreEnfants) && !empty($this->DateEmbouche) && !empty($this->Adresse) && !empty($this->Email) && !empty($this->Telephone) && !empty($this->Fonction) && !empty($this->Division) && !empty($this->Section) && !empty($this->DateObtentionEchelons) && !empty($this->mdp)) {
                    if (strlen($this->Nom )>=3 && strlen($this->Prenom )>=3) {// on verifie si le nom et prenom ne sont pas trop court

                    if (strlen($this->Sexe )< 1 OR strlen($this->Sexe )>10) { // on verifie si le titre est bon
                        $erreur = 'Le sexe est incorrecte !';
                        return $erreur;
                    }
    
                    $syntaxe = '#^[\w.-]+@[\w.-]+\.[a-zA-Z]{2,6}$#'; 
                    if(preg_match($syntaxe,$this->Email)){ /*email bon*/
                        return 'ok'; 
                    }else {
                        $erreur = 'Le mail n\'est pas au bon format';
                        return $erreur;
                    }    
                    
                } else {
                    $erreur = 'Le nom ou le prenom est trop petit';
                    return $erreur;
                }
                } else {
                    $erreur = 'Tout les champs doivent être renseigner ';
                    return $erreur;
                }
            } else {
                if (!empty($this->Codecategogie) && !empty($this->IDservice) && !empty($this->Nom) && !empty($this->Prenom) && !empty($this->DateNaissance) && !empty($this->LieuNaissance) && !empty($this->Nationalte) && !empty($this->Civilite) && !empty($this->Sexe)&& !empty($this->NombreEnfants)&& !empty($this->DateEmbouche) && !empty($this->Adresse) && !empty($this->Email) && !empty($this->Telephone)&& !empty($this->Fonction)&& !empty($this->Division) && !empty($this->Section) && !empty($this->DateObtentionEchelons) && !empty($this->mdp)) {
                    if (strlen($this->Nom )>=3 && strlen($this->Prenom )>=3) {// on verifie si le nom et prenom ne sont pas trop court
    
                    if (strlen($this->Sexe )< 1 OR strlen($this->Sexe )>3) { // on verifie si le titre est bon
                        $erreur = 'Le sexe est incorrecte !';
                        return $erreur;
                    }
    
                    $syntaxe = '#^[\w.-]+@[\w.-]+\.[a-zA-Z]{2,6}$#'; 
                    if(preg_match($syntaxe,$this->Email)){ /*email bon*/
    
                        if (strlen($this->mdp)< 3 OR strlen($this->mdp)> 20) {
                            $erreur = 'Le mot de passe doit avoir entre 3 et 10 caractères';
                            return $erreur;
                        } else{
    
                            if ($this->mdp == $this->mdp ) {
                                return 'ok';
                            } else {
                                $erreur = 'Les mots de passe doivent être identique';
                                return $erreur;
                            }
                        }
                        
                    }else {
                        $erreur = 'Le mail n\'est pas au bon format';
                        return $erreur;
                    }    
                    
                } else {
                    $erreur = 'Le nom ou le prenom est trop petit';
                    return $erreur;
                }
                } else {
                    $erreur = 'Tout les champs ne doivent pas être est vide ';
                    return $erreur;
                }
            }
            
        }

        //Ajouter un utlisateur
        public function ajout(){
            $sql = 'INSERT INTO agents (Codecategorie, IDservice, Nom, Prenom, DateNaissance, LieuNaissance, Nationalte, Civilite, Sexe,NombreEnfants,DateEmbouche,Adresse,Email,Telephone,Fonction,Division,Section,DateObtentionEchelons,mdp ) VALUE(:Codecategorie, :IDservice,:Nom,:Prenom, :DateNaissance,:LieuNaissance, :Nationalte, :Civilite, :Sexe,:NombreEnfants,:DateEmbouche,:Adresse,:Email,:Telephone,:Fonction,:Division,:Section,:DateObtentionEchelons,:mdp )';
            $requete = $this->bdd->prepare($sql);
            $requete->execute( array(
                'Codecategorie' => $this->Codecategorie, 
                'IDservice' => $this->IDservice, 
                'Nom' => $this->Nom, 
                'Prenom' => $this->Prenom, 
                'DateNaissance' => $this->DateNaissance, 
                'LieuNaissance' => $this->LieuNaissance, 
                'Nationalte' => $this->Nationalte, 
                'Civilite' => $this->Civilite,
                'Sexe' => $this->Sexe,
                'NombreEnfants' => $this->NombreEnfants,
                'DateEmbouche' => $this->DateEmbouche,
                'Adresse' => $this->Adresse,
                'Email' => $this->Email,
                'Telephone' => $this->Telephone,
                'Fonction' => $this->Fonction,
                'Division' => $this->Division,
                'Section' => $this->Section,
                'DateObtentionEchelons' => $this->DateObtentionEchelons,
                'mdp' => $this->mdp,
            ));
            return 1;
        }

        //finaliser l'inscription
        public function ajoutSuite(){
            $sql = 'INSERT INTO intervient(id_utilisateur, id_commune, date_interviention ) VALUE(:id_utilisateur, :id_commune, NOW())';
            $requete = $this->bdd->prepare($sql);
            $requete->execute( array(
                'id_utilisateur' => $_SESSION['id'] , 
                'id_commune' => $this->id_commune
            ));
            $_SESSION['temp'] = '';
            return 1;
        }

        public function modifUser($id_user){
            $sql_req = 'UPDATE utilisateur 
            SET nom=:nom, prenom=:prenom, titre =:titre, sexe=:sexe, email=:email, numerotel=:numerotel,
             id_typeutilisateur=:id_typeutilisateur, id_commune=:commune WHERE id_utilisateur=:id';
             $requet = $this->bdd->prepare($sql_req);
             $requet->execute( array(
                 'nom' => $this->nom, 
                 'prenom' => $this->prenom, 
                 'titre' => $this->titre, 
                 'sexe' => $this->sexe, 
                 'email' => $this->email, 
                 'numerotel' => $this->numerotel, 
                 'id_typeutilisateur' => $this->id_typeutilisateur, 
                 'commune' => $this->id_commune,
                 'id' => $id_user
             ));
             return 1;
        }

        public function verifMdp(){
            $sql = 'SELECT * FROM utilisateur WHERE mdp = :mdp ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('mdp' => $this->email));
            $result = $requete->fetch();

            if ($result) {
                if ($this->mdp == $this->mdp2) {
                    return 'ok';
                } else {
                    $erreur = 'Les mots de passe est ne correspondent pas !';
                    return $erreur;
                }
                
            } else {
                $erreur = 'Le mot de passe n\'existe pas';
                return $erreur;
            }
        }
        
        public function modifUserMdp($id_user){
            $sql_req = 'UPDATE utilisateur SET  mdp=:mdp WHERE id_utilisateur=:id';
             $requet = $this->bdd->prepare($sql_req);
             $requet->execute( array( 
                 'mdp' => $this->mdp,
                 'id' => $id_user
             ));
             return 1;
        }

        public function getUser($id){
            $sql = 'SELECT * FROM utilisateur WHERE id_utilisateur = :id ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('id' => $id));
            if ($result = $requete->fetch()) {
                
                $value = array(
                                'name' => $result['nom'],
                                'last_name' => $result['prenom'],
                                'title' => $result['titre'],
                                'email' => $result['email'],
                                'gender' => $result['sexe'],
                                'phone_number' => $result['numerotel']
                             );
                return $value;
            }
        }

        public function getCommune(){
            $sql = 'SELECT * FROM commune WHERE id_commune = :id ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('id' => $_SESSION['id_commune']));
            if ($result = $requete->fetch()) {
                return $result;
            }
        }

        //Ouvrir la session du nouveau utlisateur
        public function CreeSession(){
            $sql = 'SELECT * FROM utilisateur WHERE nom = :nom ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('nom' => $this->nom));

            $result = $requete->fetch();
            $_SESSION['id'] = $result['id_utilisateur'];
            $_SESSION['nom'] = $result['nom'];
            $_SESSION['prenom'] = $result['prenom'];
            $_SESSION['titre'] = $result['titre'];
            $_SESSION['email'] = $result['email'];
            $_SESSION['sexe'] = $result['sexe'];
            $_SESSION['numerotel'] = $result['numerotel'];
            $_SESSION['id_typeUtilisateur'] = $result['id_typeutilisateur'];
            $_SESSION['id_commune'] = $result['id_commune'];
            $_SESSION['temp'] = 'ok';
            
            return 1;
            
        }
    }
    
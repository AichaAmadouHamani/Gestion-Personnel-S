<?php session_start();
    include_once 'connexion_bdd.php';

    class connexion    {
        private $Email;
        private $mdp;
        private $bdd;

        public function __construct($Email,  $mdp)
        {
            $this->Email =$Email;
            $this->mdp= $mdp;
            $this->bdd = bdd();
        }

        public function verif(){
            $sql = 'SELECT * FROM agents WHERE Email = :Email ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('Email' => $this->Email));
            $result = $requete->fetch();

            if ($result) {
                if ($this->mdp == $result['mdp']) {
                    return 'ok';
                } else {
                    $erreur = 'Le mot de passe est incorrecte !';
                    return $erreur;
                }
                
            } else {
                $erreur = 'L\'adresse email n\'existe pas';
                return $erreur;
            }

           /* $sql = 'SELECT * FROM intervient WHERE id_utilisateur = :id_utilisateur ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('id_utilisateur' => $result['id_utlisateur']));
            $resulta = $requete->fetch();

            if ($resulta) {
                $sql = 'SELECT c.id_commune, i.id_commune  FROM commune c, intervient i WHERE i.id_commune = c.id_commune AND i.id_utilisateur = :id_utilisateur ';
                $requete = $this->bdd->prepare($sql);
                $requete->execute(array('id_utilisateur' => $result['id_utlisateur']));
                $resulta = $requete->fetch();
            }*/
            
        }


        //Ouvrir la session du nouveau utlisateur
        public function CreeSession(){
            $sql = 'SELECT * FROM agents WHERE Email = :Email';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('Email' => $this->Email));

            $result = $requete->fetch();
            $_SESSION['Matriculeagent'] = $result['Matriculeagent'];
            $_SESSION['Codecategorie'] = $result['Codecategorie'];
            $_SESSION['IDservice'] = $result['IDservice'];
            $_SESSION['Nom'] = $result['Nom'];
            $_SESSION['Prenom'] = $result['Prenom'];
            $_SESSION['DateNaissance'] = $result['DateNaissance'];
            $_SESSION['LieuNaissance'] = $result['LieuNaissance'];
            $_SESSION['Nationalite'] = $result['Nationalite'];
            $_SESSION['Sexe'] = $result['Sexe'];
            $_SESSION['NombreEnfants'] = $result['NombreEnfants'];
            $_SESSION['DateEmbouche'] = $result['DateEmbouche'];
            $_SESSION['Adresse'] = $result['Adresse'];
            $_SESSION['Email'] = $result['Email'];
            $_SESSION['Telephone'] = $result['Telephone'];
            $_SESSION['Fonction'] = $result['Fonction'];
            $_SESSION['Division'] = $result['Division'];
            $_SESSION['Section'] = $result['Section'];
            $_SESSION['DateObtentionEchelons'] = $result['DateObtentionEchelons'];
            $_SESSION['mdp'] = $result['mdp'];
            $_SESSION['profile'] = $result['role'];
            //$_SESSION['temp'] = 'ok';
            
            return 1;
            
        }
    }
    
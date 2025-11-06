<?php session_start();
    include_once 'connexion_bdd.php';

    class connexion    {
        private $Email;
        private $Mdp;
        private $bdd;

        public function __construct($Email,  $Mdp)
        {
            $this->Email =$Email;
            $this->Mdp= $Mdp;
            $this->bdd = bdd();
        }

        public function verif(){
            $sql = 'SELECT * FROM utilisateurs WHERE Email = :Email ';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('Email' => $this->Email));
            $result = $requete->fetch();

            if ($result) {
                if ($this->Mdp == $result['Mdp']) {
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
            $sql = 'SELECT * FROM utilisateurs WHERE Email = :Email';
            $requete = $this->bdd->prepare($sql);
            $requete->execute(array('Email' => $this->Email));

            $result = $requete->fetch();
            $_SESSION['id_users'] = $result['id_users'];
            $_SESSION['Nom'] = $result['Nom'];
            $_SESSION['Email'] = $result['Email'];
            $_SESSION['Mdp'] = $result['Mdp'];
            $_SESSION['Roles'] = $result['Roles'];
            //$_SESSION['temp'] = 'ok';
            
            return 1;
            
        }
    }
    
<?php include_once 'connexion_bdd.php';
class admin{
    
    public function __construct() {
        
    }

    public function nombre_utilisateur(){
        $sql ="SELECT * FROM utilisateur";
        $requete = bdd() ->query($sql);
        $i=0;
        while ($result = $requete->fetch()) {
            $i++;
        }
        echo $i;
    }

    public function nombre_commune(){
        $sql ="SELECT * FROM commune";
        $requete = bdd() ->query($sql);
        $i=0;
        while ($result = $requete->fetch()) {
            $i++;
        }
        echo $i;
    }

    public function nombre_document(){
        $sql ="SELECT * FROM librairie";
        $requete = bdd() ->query($sql);
        $i=0;
        while ($result = $requete->fetch()) {
            $i++;
        }
        echo $i;
    }

    public function nombre_sujet(){
        $sql ="SELECT * FROM sujet";
        $requete = bdd() ->query($sql);
        $i=0;
        while ($result = $requete->fetch()) {
            $i++;
        }
        echo $i;
    }

    public function affiche(){
        $sql ="SELECT * FROM agents ";
        $requete = bdd() ->query($sql);
        
        while ($result = $requete->fetch()) {
            
            echo ' <tr>
                    <td>'.$result['Matriculeagent'].'</td>
                    <td>'.$result['Codecategorie'].'</td>
                    <td>'.$result['IDservice'].'</td>
                    <td>'.$result[''].'</td>
                    <td>'.$result[''].'</td>
                    <td>'.$result['co'].'</td>
             
                    </tr>';
        }
        echo '</tbody>
      </table>
    </div>';
    }

    public function affiche_utilisateur(){
        $sql ="SELECT * FROM utilisateur";
        $requete = bdd() ->query($sql);
        echo '<div class="row">
        <div class="col-md-12 table-responsive">
          <section class="panel">
            <header class="panel-heading">
              Liste des utilisateurs
            </header>

            <table class="table table-striped table-advance table-hover">
              <tbody>
                <tr>
                  <th><i class="icon_profile"></i> Nom</th>
                  <th><i class="icon_profile"></i> Prénom</th>
                  <th><i class="icon_mail_alt"></i> Email</th>
                  <th><i class="icon_contacts"></i> Contact</th>
                  <th><i class="fa fa-female"></i> Sexe</th>
                  <th><i class="icon_profile"></i> Type</th>
                  <th><i class="icon_cogs"></i> Action</th>
                </tr>';
        while ($result = $requete->fetch()) {
            
                echo ' <tr>
                    <td>'.$result['nom'].'</td>
                    <td>'.$result['prenom'].'</td>
                    <td>'.$result['email'].'</td>
                    <td>'.$result['numerotel'].'</td>
                    <td>'.$result['sexe'].'</td>
                    <td>';
                    //.$result['id_typeutilisateur'].
                    $sql2 ="SELECT * FROM `type_utilisateur` where `id_typeutilisateur`='".$result['id_typeutilisateur']."'";
                    $requete2 = bdd() ->query($sql2);
                    $result2 = $requete2->fetch();
                    echo $result2['libelle'];

                echo '</td>
                    <td>
                      <div class="btn-group">
                        <a class="btn btn-primary" href=afficher.php?modif='.$result['id_utilisateur'].'><i class="icon_tools"></i></a>
                      </div>
                    </td>
                  </tr>';
                  
                
        }
        echo '</tbody>
        </table>
      </section>
    </div>
  </div>' ;
    }

    public function affiche_commune(){
        $sql ="SELECT * FROM commune";
        if(isset($_GET['region'])) $sql .= " where `id_region`=".$_GET['region'];

        $requete = bdd() ->query($sql);

        echo '<div class="row">
        <div class="col-md-12 table-responsive">
          <section class="panel">
            <header class="panel-heading">
              Liste des commune
            </header>

            <table class="table table-striped table-advance table-hover">
              <tbody>
                <tr>
                  <th><i class="icon_profile"></i> Libéllé</th>
                  <th><i class="fa fa-envelope"></i> Email</th>
                  <th><i class="fa fa-phone"></i> Téléphone</th>
                  <th><i class="icon_cogs"></i> Action</th>
                </tr>';
        while ($result = $requete->fetch()) {
            
                echo ' <tr>
                    <td>'.$result['nom_commune'].'</td>
                    <td>'.$result['email_commune'].'</td>
                    <td>'.$result['num_telephone'].'</td>
                    <td>
                      <div class="btn-group">
                        <a class="btn btn-success" href="ajout_commune.php?modif='.$result['id_commune'].'"><i class="fa fa-edit"></i></a>
                      </div>
                    </td>
                  </tr>';
                  
                
        }
        echo '</tbody>
        </table>
      </section>
    </div>
  </div>' ;
    }
}

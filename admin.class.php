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
        $sql ="SELECT u.nom un, u.prenom up, u.email um 
        FROM utilisateur u";
        $requete = bdd() ->query($sql);
        
        echo '<div class="panel-body table-responsive">
        <table class="table bootstrap-datatable countries">
          <thead>
            <tr>
              <th>Nom</th>
              <th>Prenom</th>
              <th>Contact</th>
            </tr>
          </thead>
          <tbody>';
        while ($result = $requete->fetch()) {
            
            echo ' <tr>
                    <td>'.$result['un'].'</td>
                    <td>'.$result['up'].'</td>
                    <td>'.$result['um'].'</td>
                    </tr>';
        }
        echo '</tbody>
      </table>
    </div>';
    }

    public function affiche_agents(){
        $sql ="SELECT * FROM agents";
        $requete = bdd() ->query($sql);
        echo '<div class="row">
        <div class="col-md-12 table-responsive">
          <section class="panel">
            <header class="panel-heading">
              Liste des agents
            </header>

            <table class="table table-striped table-advance table-hover">
              <tbody>
                <tr>
                <th><i class="icon_mail_alt"></i> Matriculeagent</th>
                  <th><i class="icon_mail_alt"></i> Nom</th>
                  <th><i class="icon_contacts"></i> Prenom</th>
                  <th><i class="icon_profile"></i> DateNaissance</th>
                  <th><i class="icon_profile"></i> LieuNaissance</th>
                  <th><i class="icon_profile"></i> Nationalite</th>
                  <th><i class="icon_profile"></i> Fonction</th>
                    <th><i class="icon_profile"></i> Action </th>
                </tr>';
        while ($result = $requete->fetch()) {
            
                echo ' <tr>
                    <td>'.$result['Matriculeagent'].'</td>
                    <td>'.$result['Nom'].'</td>
                    <td>'.$result['Prenom'].'</td>
                    <td>'.$result['DateNaissance'].'</td>
                    <td>'.$result['LieuNaissance'].'</td>
                    <td>'.$result['Nationalte'].'</td>
                    <td>'.$result['Fonction'].'</td>
                  
                    ';
                    $sql2 ="SELECT * FROM `agents` where `Matriculeagent`='".$result['Matriculeagent']."'";
                    $requete2 = bdd() ->query($sql2);
                    $result2 = $requete2->fetch();

                    echo '
                    
                      <div class="btn-group">
                      <td>
                       <a class="btn btn-success" href=Modifier.php?modif='.$result['Matriculeagent'].'><i class="glyphicon glyphicon-plus-sign"></i>Modifier</a></td>
                                         </div>
                   
                 </tr>'; 
                
        }
        echo 
        
        '</tbody>
        </table>
      </section>
    </div>
  </div>' ;
    }

    public function affiche_conges(){
        $sql ="SELECT * FROM conges";
        $requete = bdd() ->query($sql);

        echo '<div class="row">
        <div class="col-md-12 table-responsive">
          <section class="panel">
            <header class="panel-heading">
              Confirmation des demandes de congé
            </header>

            <table class="table table-striped table-advance table-hover">
              <tbody>
                <tr>
                  <th><i class="fa fa-envelope"></i> Libelle</th>
                  <th><i class="fa fa-phone"></i> DateDepart</th>
                  <th><i class="fa fa-phone"></i> DateDernierRetout</th>
                  <th><i class="icon_cogs"></i> DateRetour</th>
                  <th><i class="icon_cogs"></i> NombreJoursAutorise</th>
                  <th><i class="icon_cogs"></i> Approbation</th>
                  
                </tr>';
        while ($result = $requete->fetch()) {
            
                echo ' <tr>
                   
                    <td>'.$result['Libelle'].'</td>
                    <td>'.$result['DateDepart'].'</td>
                    <td>'.$result['DateDernierRetout'].'</td>
                    <td>'.$result['DateRetour'].'</td>
                    <td>'.$result['NombreJoursAutorise'].'</td>
                    <div class="btn-group">
                    <td>
                    <a class="btn btn-success" href="/gp/Accepter.php"><i class="glyphicon glyphicon-ok-sign"></i>Accepter</a>
                    <a class="btn btn-danger" href="/gp/Refuser.php"><i class="glyphicon glyphicon-ban-circle"></i>Refuser</a></td>
                    </div>
         </tr>';    
                
        }
        echo '</tbody>
        </table>
      </section>
      </div>
  </div>' ;
    }
public function affiche_type_permissions(){
  $sql ="SELECT * FROM typepermission";
  $requete = bdd() ->query($sql);

  echo '<div class="row">
  <div class="col-md-12 table-responsive">
    <section class="panel">
      <header class="panel-heading">
        Confirmation des demandes de permissions
      </header>

      <table class="table table-striped table-advance table-hover">
        <tbody>
          <tr>
            <th><i class="fa fa-envelope"></i> NombreJoursAutorise</th>
            <th><i class="fa fa-phone"></i> DateDepart</th>
            <th><i class="icon_cogs"></i> DateRetour</th>
            <th><i class="icon_cogs"></i> Motif</th>
            <th><i class="icon_cogs"></i> Nature</th>
            <th><i class="icon_cogs"></i> Approbation</th>
          </tr>';
  while ($result = $requete->fetch()) {
      
          echo ' <tr>
              <td>'.$result['NombreJoursAutorise'].'</td>
              <td>'.$result['DateDepart'].'</td>
              <td>'.$result['DateRetour'].'</td>
              <td>'.$result['Motif'].'</td>
              <td>'.$result['Nature'].'</td>
              <div class="btn-group">
                    <td>
                       <a class="btn btn-success" href="/gp/Accepter.php"><i class="glyphicon glyphicon-ok-sign"></i>Accepter</a>
                       <a class="btn btn-danger" href="/gp/Refuser.php"><i class="glyphicon glyphicon-ban-circle"></i>Refuser</a></td>
                       </div>
            </tr>';    
  }
  echo '</tbody>
  </table>
</section>
</div>
</div>' ;
}
public function affiche_recrutement(){
  $sql ="SELECT * FROM recrutement";
  $requete = bdd() ->query($sql);

  echo '<div class="row">
  <div class="col-md-12 table-responsive">
    <section class="panel">
      <header class="panel-heading">
        Liste des candidats
      </header>

      <table class="table table-striped table-advance table-hover">
        <tbody>
          <tr>
            <th><i class="fa fa-envelope"></i> Nom</th>
            <th><i class="fa fa-phone"></i> Prenom</th>
            <th><i class="icon_cogs"></i> Email</th>
            <th><i class="icon_cogs"></i> Telephone</th>
            <th><i class="icon_cogs"></i> Poste</th>
            <th><i class="icon_cogs"></i> CV</th>
            <th><i class="icon_cogs"></i> LettreMotivation</th>
            <th><i class="icon_cogs"></i> Action</th>
          </tr>';
  while ($result = $requete->fetch()) {
      
          echo ' <tr>
              <td>'.$result['Nom'].'</td>
              <td>'.$result['Prenom'].'</td>
              <td>'.$result['Email'].'</td>
              <td>'.$result['Telephone'].'</td>
              <td>'.$result['Poste'].'</td>
              <td>'.$result['CV'].'</td>
              <td>'.$result['LettreMotivation'].'</td>
             
              <td>
       <a class="btn btn-success" href="/gp/sendgmail/index.php"><i class="glyphicon glyphicon-ok-sign"></i>Confirmer</a>
     <a class="btn btn-danger" href="/gp/attestation.php"><i class="glyphicon glyphicon-ban-circle"></i>Imprimer</a></td>
                       
            </tr>';    
  }
  echo '</tbody>
  </table>
</section>
</div>
</div>' ;
}
}
<?php  session_start();
if (!isset( $_SESSION['id_users'])){


        header('Location:login1.php');
}?>
<!DOCTYPE html>
<html>
<head>
	<title>Récupération des données</title>
</head>
<body>
<?php
 include_once 'sousmenu.html';
 include_once 'connexion_bdd.php';
 
	//Connexion à la base de données
//instanciation d'un objet PDO pour creer une connexion à la base de donnée
$bddPDO = new PDO('mysql:host=localhost;dbname=gp', 'root', '');
$bddPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$requete = "SELECT * FROM agents ORDER BY id_agents ASC";
$result = $bddPDO->query($requete);

if (!$result){
	echo "La récupération des données a rencontré un probléme!";

}else{
	$nbre_agents = $result->rowCount();
}
?>

<div class="row">
        <div class="col-md-12 table-responsive">
          <section class="panel">
            <header class="panel-heading">
              Liste des agents
			  <h4>Il y a <?=$nbre_agents?> agents</h4>
<table border="1">

    </div>
</form>
</div>
            </header>

            <table class="table table-striped table-advance table-hover">
              <tbody>
               
                <th><i class="icon_mail_alt"></i> Matriculeagent</th>
                  <th><i class="icon_mail_alt"></i> Nom</th>
                  <th><i class="icon_contacts"></i> Prenom</th>
                  <th><i class="icon_profile"></i> DateNaissance</th>
                  <th><i class="icon_profile"></i> LieuNaissance</th>
                  <th><i class="icon_profile"></i> Nationalite</th>
                  <th><i class="icon_profile"></i> Fonction</th>
                  <th><i class="icon_profile"></i> Section</th>
                    <th><i class="icon_profile"></i> Action </th>
                </tr>

<?php

while($ligne= $result->fetch(PDO::FETCH_NUM)){
	
	echo ' <tr>';
	echo'
	
	<td>'.$ligne[3].'</td>
	<td>'.$ligne[4].'</td>
	<td>'.$ligne[5].'</td>
	<td>'.$ligne[6].'</td>
	<td>'.$ligne[7].'</td>
	<td>'.$ligne[8].'</td>
	<td>'.$ligne[16].'</td>
  <td>'.$ligne[18].'</td>';
	
		
	

	?>
	<td>
		<a href="modifier_agent.php?id_agents=<?=$ligne[0]?>">Modifier</a>

	</td>

	
     
	
	

	<?php

	echo "</tr>";
}

?>

</table>
<?php
$result->closeCursor();


?>
            
</body>
</form>
                </div>
              </div>
            </section>
            <footer> <button class="btn btn-defaul btn-lg btn-sm btn-xs btn-block">@ SOMAIR @ société des mines de l'air<br>
Et une filiale d'orano avec un capital de 4,349 milliards de Francs CFA </button></footer>

          </div>
        </div>
      <div class="text-right">
        <div class="credits">
</html>
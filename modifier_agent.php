<!DOCTYPE html>
<html>
<head>
	<title>Modification d'un agentt</title>
</head>
<body>

<?php

  include_once 'Sousmenu.html';
	$bddPDO = new PDO('mysql:host=localhost;dbname=gp', 'root', '');
$bddPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if(!isset($_POST['modif']))

{

$id_agents= $_GET['id_agents'];

$requete = "SELECT * FROM agents WHERE id_agents='$id_agents'";

$result = $bddPDO->query($requete);

$data=$result->fetch(PDO::FETCH_ASSOC);

?>

<form action="modifier_agent.php" method="post">
	<fieldset>
	<section class="col-md-10 admin-index" id="main-content">
    <div class="row">
          <div class="col-lg-12">
            <section class="panel">
              <header class="panel-heading">
		<legend><b>Modifier vos données</b></legend>
		<table>
			<tr><td>Codecategorie:</td><td><input type="text" name="Codecategorie" size="60" value="<?=$data['Codecategorie']?>"></td></tr>

			<tr><td>IDservice:</td><td><input type="text" name="IDservice" size="60" value="<?=$data['IDservice']?>"></td></tr>
			<tr><td>Matriculeagent:</td><td><input type="text" name="Matriculeagent" size="60" value="<?=$data['Matriculeagent']?>"></td></tr>
			
				<tr><td>Nom:</td><td><input type="text" name="Nom" size="60" value="<?=$data['Nom']?>"></td></tr>

				<tr><td>Prénom:</td><td><input type="text" name="Prenom" size="60" value="<?=$data['Prenom']?>"></td></tr>

				<tr><td>DateNaissance:</td><td><input type="text" name="DateNaissance" size="60" value="<?=$data['DateNaissance']?>"></td></tr>

				<tr><td>LieuNaissance:</td><td><input type="text" name="LieuNaissance" size="60" value="<?=$data['LieuNaissance']?>"></td></tr>

				<tr><td>Nationalte:</td><td><input type="text" name="Nationalte" size="60" value="<?=$data['Nationalte']?>"></td></tr>

				<tr><td>Civilite:</td><td><input type="text" name="Civilite" size="60" value="<?=$data['Civilite']?>"></td></tr>

				<tr><td>Sexe:</td><td><input type="text" name="Sexe" size="60" value="<?=$data['Sexe']?>"></td></tr>

				<tr><td>NombreEnfants:</td><td><input type="text" name="NombreEnfants" size="60" value="<?=$data['NombreEnfants']?>"></td></tr>

				<tr><td>DateEmbouche:</td><td><input type="text" name="DateEmbouche" size="60" value="<?=$data['DateEmbouche']?>"></td></tr>

				<tr><td>Adresse:</td><td><input type="text" name="Adresse" size="60" value="<?=$data['Adresse']?>"></td></tr>

				<tr><td>Email:</td><td><input type="text" name="Email" size="60" value="<?=$data['Email']?>"></td></tr>

				<tr><td>Telephone:</td><td><input type="text" name="Telephone" size="60" value="<?=$data['Telephone']?>"></td></tr>

				<tr><td>Fonction:</td><td><input type="text" name="Fonction" size="60" value="<?=$data['Fonction']?>"></td></tr>

				<tr><td>Division:</td><td><input type="text" name="Division" size="60" value="<?=$data['Division']?>"></td></tr>

				<tr><td>Section:</td><td><input type="text" name="Section" size="60" value="<?=$data['Section']?>"></td></tr>

				<tr><td>DateObtentionEchelons:</td><td><input type="text" name="DateObtentionEchelons" size="60" value="<?=$data['DateObtentionEchelons']?>"></td></tr>

				<tr><td>mdp:</td><td><input type="text" name="mdp" size="60" value="<?=$data['mdp']?>"></td></tr>

			<tr><td><input type="reset" value="Annuler">
				<td><input type="submit" name="modif" value="Modifier"></td>
			</tr>

		</table>
	</fieldset>

	<input type="hidden" name="id_agents" value="<?=$id_agents?>">

</form>
<footer> <button class="btn btn-defaul btn-lg btn-sm btn-xs btn-block">@ SOMAIR @ société des mines de l'air<br>
Et une filiale d'orano avec un capital de 4,349 milliards de Francs CFA </button></footer>

<?php

$result->closeCursor();

}

else


	if(isset($_POST['Codecategorie']) && isset($_POST['IDservice']) && isset($_POST['Matriculeagent']) && isset($_POST['Nom']) && isset($_POST['Prenom']) && isset($_POST['DateNaissance'])
&& isset($_POST['LieuNaissance'])&& isset($_POST['Nationalte'])&& isset($_POST['Civilite'])&& isset($_POST['Sexe'])&& isset($_POST['NombreEnfants'])&& isset($_POST['DateEmbouche'])&& isset($_POST['Adresse'])&& isset($_POST['Email'])&& isset($_POST['Telephone'])&& isset($_POST['Fonction'])&& isset($_POST['Division'])&& isset($_POST['Section'])&& isset($_POST['DateObtentionEchelons'])&& isset($_POST['mdp'])){
    $Codecategorie = $_POST['Codecategorie'];
	$IDservice = $_POST['IDservice'];
	$Matriculeagent = $_POST['Matriculeagent'];
	$Nom = $_POST['Nom'];
	$Prenom = $_POST['Prenom'];
	$DateNaissance = $_POST['DateNaissance'];
	$LieuNaissance = $_POST['LieuNaissance'];
	$Nationalte = $_POST['Nationalte'];
	$Civilite = $_POST['Civilite'];
	$Sexe = $_POST['Sexe'];
	$NombreEnfants = $_POST['NombreEnfants'];
	$DateEmbouche = $_POST['DateEmbouche'];
	$Adresse = $_POST['Adresse'];
	$Email = $_POST['Email'];
	$Telephone = $_POST['Telephone'];
	$Fonction = $_POST['Fonction'];
	$Division = $_POST['Division'];
	$Section = $_POST['Section'];
	$DateObtentionEchelons = $_POST['DateObtentionEchelons'];
	$mdp = $_POST['mdp'];

	$id_agents= $_POST['id_agents'];

	$requete = $bddPDO->prepare('UPDATE agents SET Codecategorie=:Codecategorie, IDservice=:IDservice,Matriculeagent=:Matriculeagent, Nom=:Nom, Prenom=:Prenom, DateNaissance=:DateNaissance,LieuNaissance=:LieuNaissance,Nationalte=:Nationalte,Civilite=:Civilite,Sexe=:Sexe,NombreEnfants=:NombreEnfants,DateEmbouche=:DateEmbouche,Adresse=:Adresse,Email=:Email,Telephone=:Telephone,Fonction=:Fonction,Division=:Division,Section=:Section,DateObtentionEchelons=:DateObtentionEchelons, mdp=:mdp WHERE id_agents=:id_agents' );

	$requete->bindvalue(':Codecategorie', $Codecategorie);
	$requete->bindvalue(':IDservice', $IDservice);
	$requete->bindvalue(':Matriculeagent', $Matriculeagent);
	$requete->bindvalue(':Nom', $Nom);
	$requete->bindvalue(':Prenom', $Prenom);
	$requete->bindvalue(':DateNaissance', $DateNaissance);
	$requete->bindvalue(':LieuNaissance', $LieuNaissance);
	$requete->bindvalue(':Nationalte', $Nationalte);
	$requete->bindvalue(':Civilite', $Civilite);
	$requete->bindvalue(':Sexe', $Sexe);
	$requete->bindvalue(':NombreEnfants', $NombreEnfants);
	$requete->bindvalue(':DateEmbouche', $DateEmbouche);
	$requete->bindvalue(':Adresse', $Adresse);
	$requete->bindvalue(':Email', $Email);
	$requete->bindvalue(':Telephone', $Telephone);
	$requete->bindvalue(':Fonction', $Fonction);
	$requete->bindvalue(':Division', $Division);
	$requete->bindvalue(':Section', $Section);
	$requete->bindvalue(':DateObtentionEchelons', $DateObtentionEchelons);
	$requete->bindvalue(':mdp', $mdp);
	$requete->bindvalue(':id_agents', $id_agents);

	$result = $requete->execute();

	if(!$result){
		echo "Un problème est survenu , les modifications n'ont pas été faites!";
	}
	else{
		echo "Vos modifications ont été bien effectuées";
		header("Location:afficher_agents.php");
	}

}
else{

	echo "Modifiez vos coordonnées";

}

?>
</body>
</html>
<?php  session_start();
if (!isset( $_SESSION['id_users'])){


        header('Location:login1.php');
}?>
<?php  
  include_once 'connexion_bdd.php';
  include_once 'recrutement.inscription.php';
  include_once 'admin.class.php';
  include_once 'sousmenu.html';
  
  if (isset($_POST['Nom']) && isset($_POST['Prenom'])  && isset($_POST['Genre']) && isset($_POST['Email']) && isset($_POST['Telephone']) && isset($_POST['Poste']) && isset($_POST['Niveauetude']) && isset($_POST['CV']) && isset($_POST['LettreMotivation'])){
 
 $inscription = new inscription($_POST['Nom'], $_POST['Prenom'], $_POST['Genre'], $_POST['Email'], $_POST['Telephone'], $_POST['Poste'], $_POST['Niveauetude'],$_POST['CV'], $_POST['LettreMotivation']);{
   $reussi=$inscription->ajout();
   
   if($reussi){
     header("location:afficher_recrutement.php");
   }
   else {
     $erreur='une erreur s\'est produite';
   }
 }
}
?>

 <!--sidebar end-->

 <!--main content start-->
 <section class="col-md-10 admin-index" id="main-content">
 <div class="row">
       <div class="col-lg-12">
         <section class="panel">
           <header class="panel-heading">
                           Formulaire de candidature
           </header>
           <div class="panel-body">
             <div class="form">
               <form class="form-validate form-horizontal" id="feedback_form" method="post" action="">
               
                 <div class="form-group ">
                   <label for="Nom" class="control-label col-lg-2">Nom<span class="required">*</span></label>
                   <div class="col-lg-10">
                     <input type="text" name="Nom" required class="form-control" placeholder="Veuillez entre votre nom" id="Nom">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="Prenom" class="control-label col-lg-2">prenom<span class="required">*</span></label>
                   <div class="col-lg-10">
                     <input type="text" name="Prenom" required class="form-control" placeholder="Veuillez entrer votre prenom" id="Prenom">
                   </div>
                 </div>
                 
                 <div class="form-group ">
                   <label for="Genre" class="control-label col-lg-2">Genre<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <select class="form-control" required name="Genre" id="Genre">
                      <option value="Feminin">Feminin</option>
                      <option value="Masculin">Masculin</option></select>
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="Email" class="control-label col-lg-2">Email<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <input type="text" class="form-control" required name="Email" placeholder="votre adresse email" id="Email">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="Telephone" class="control-label col-lg-2">Telephone<span class="required">*</span></label>
                   <div class="col-lg-10">
                     <input type="text" required class="form-control" name="Telephone" placeholder="Entrer votre numero de telephone" id="Telephone">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="Poste" class="control-label col-lg-2">Poste</label>
                   <div class="col-lg-10">
                   <select class="form-control" required name="Poste" id="Poste">
                      <option value="Informaticien">Informaticien</option>
                      <option value="Gestionnaire">Gestionnaire</option>
                      <option value="Comptable">Comptable</option>
                      <option value="Secretaire">Secretaire</option>
                      <option value="Administrateur">Administrateur</option>
                      <option value="Banquier">Banquier</option></select>
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="Niveauetude" class="control-label col-lg-2">Niveauetude</label>
                   <div class="col-lg-10">
                   <select class="form-control" required name="Niveauetude" id="Niveauetude">
                      <option value="Bac+2">BAC+2</option>
                      <option value="Licence">Licence</option>
                      <option value="Master1">Master1</option>
                      <option value="Master2">Master2</option>
                      <option value="Doctorat">Doctorat</option></select>
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="CV" class="control-label col-lg-2">CV</label>
                   <div class="col-lg-10">
                   <input type="file"  class="form-control" name="CV" placeholder="Veuillez entre votre cv" id="CV">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="LettreMotivation" class="control-label col-lg-2">LettreMotivation</label>
                   <div class="col-lg-10">
                   <input type="file"  class="form-control" name="LettreMotivation" placeholder="Veuillez entre votre lettre de motivation" id="LettreMotivation">
                   </div>
                 </div>
                 <input class="btn btn-success" type="submit" value="Soumettre">

                
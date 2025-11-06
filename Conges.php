<?php  session_start();
if (!isset( $_SESSION['id_users'])){


        header('Location:login1.php');
}?>
<?php  

include_once 'connexion_bdd.php';
include_once 'admin.class.php';
include_once 'conges.inscription.php'; 
include("Sousmenu.html");
if (isset($_POST['id_agents']) && isset($_POST['Libelle']) && isset($_POST['DateDepart']) && isset($_POST['DateDernierRetout']) && isset($_POST['DateRetour']) && isset($_POST['NombreJoursAutorise'])){
 
 $inscription = new inscription($_POST['id_agents'],$_POST['Libelle'], $_POST['DateDepart'], $_POST['DateDernierRetout'], $_POST['DateRetour'], $_POST['NombreJoursAutorise']);{
   $reussi=$inscription->ajout();
   
   if($reussi){
     header("location:afficher_conges.php");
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
                           Traitement des conges
           </header>
           <div class="panel-body"> </div>
             <div class="form">
               <form class="form-validate form-horizontal" id="feedback_form" method="post" action="">
                 <div class="form-group ">
                   <label for="Libelle" class="control-label col-lg-2">Libelle<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <select class="form-control" required name="Libelle" id="Libelle">
                      <option value="Maternite">Maternite</option>
                      <option value="Annuel">Annuel</option>
                      <option value="Formation">Formation</option></select>
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="DateDernierRetout" class="control-label col-lg-2">DateDernierRetout<span class="required">*</span></label>
                   <div class="col-lg-10">
                     <input type="date" name="DateDernierRetout" required class="form-control" placeholder="Veuillez entre la date dernier retout" id="DateDernierRetout">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="DateDepart" class="control-label col-lg-2">DateDepart<span class="required">*</span></label>
                   <div class="col-lg-10">
                     <input type="date" name="DateDepart" required class="form-control" placeholder="Veuillez entre la date du depart" id="DateDepart">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="DateRetour" class="control-label col-lg-2">DateRetour<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <input type="date" class="form-control" required name="DateRetour" placeholder="votre date de retour" id="DateRetour">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="NombreJoursAutorise" class="control-label col-lg-2">NombreJoursAutorise<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <input type="number" class="form-control" required name="NombreJoursAutorise" placeholder="entrer le nombre de jours autorise" id="NombreJoursAutorise">
                </div>
                 </div>
                 <input class="btn btn-success" type="submit" value="Envoyer">
                 <input class="btn btn-danger" type="submit" value="Annuler">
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
        

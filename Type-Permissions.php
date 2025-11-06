<?php  session_start();
if (!isset( $_SESSION['id_users'])){


        header('Location:login1.php');
}?>
<?php  

include_once 'connexion_bdd.php';
include_once 'admin.class.php';
include_once 'Type-Permissions.inscription.php'; 
include("Sousmenu.html");
if (isset($_POST['NombreJoursAutorise']) && isset($_POST['DateDepart']) && isset($_POST['DateRetour']) && isset($_POST['Motif']) && isset($_POST['Nature'])){
 
 $inscription = new inscription($_POST['NombreJoursAutorise'], $_POST['DateDepart'], $_POST['DateRetour'], $_POST['Motif'], $_POST['Nature']);{
   $reussi=$inscription->ajout();
   
   if($reussi){
     header("location:afficher_Type-Permissions.php");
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
                           Traitement des permissions
           </header>
           <div class="panel-body"> </div>
             <div class="form">
               <form class="form-validate form-horizontal" id="feedback_form" method="post" action="Type-Permissions.php">
                 <div class="form-group ">
                   <label for="NombreJoursAutorise" class="control-label col-lg-2">NombreJoursAutorise<span class="required">*</span></label>
                   <div class="col-lg-10">
                     <input type="text" name="NombreJoursAutorise" required class="form-control" placeholder="Veuillez entre le nombre de jours" id="NombreJoursAutorise">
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
                     <input type="date" name="DateRetour" required class="form-control" placeholder="Veuillez entre la date de retour" id="DateRetour">
                   </div>
                 </div>
                 <div class="form-group ">
                   <label for="Motif" class="control-label col-lg-2">Motif<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <select class="form-control" required name="Motif" id="Motif">
                      <option value="Dece">Dece</option>
                      <option value="Mariage">Mariage</option>
                      <option value="Babpteme">Babpteme</option></select>
                </div>
                 </div>
                 <div class="form-group ">
                   <label for="Nature" class="control-label col-lg-2">Nature<span class="required">*</span></label>
                   <div class="col-lg-10">
                   <select class="form-control" required name="Nature" id="Nature">
                      <option value="Exceptionconventionnelle">Exceptionconventionnelle</option>
                      <option value="Conventionnelle">Conventionnelle</option></select>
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
        
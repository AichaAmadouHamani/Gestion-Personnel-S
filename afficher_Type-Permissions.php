<?php  session_start();
if (!isset( $_SESSION['id_users'])){


        header('Location:login1.php');
}?>
<?php 
  include_once 'admin.class.php';
  include_once 'Sousmenu.html';

  $admin = new admin();

                 
    
           
           $admin->affiche_type_permissions(); 
          
          ?> 
          <footer> <button class="btn btn-defaul btn-lg btn-sm btn-xs btn-block">@ SOMAIR @ société des mines de l'air<br>
Et une filiale d'orano avec un capital de 4,349 milliards de Francs CFA </button></footer>

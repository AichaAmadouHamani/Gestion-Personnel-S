<?php  session_start();
if (!isset( $_SESSION['id_users'])){


        header('Location:login1.php');
}?>
<?php 

  include_once 'connexion_bdd.php';
  include_once 'agents.inscription.php';
  include_once 'admin.class.php';
  include_once 'Sousmenu.html';

  if ( isset($_POST['Codecategorie']) && isset($_POST['IDservice']) && isset($_POST['Matriculeagent']) && isset($_POST['Nom']) && isset($_POST['Prenom']) && isset($_POST['DateNaissance']) && isset($_POST['LieuNaissance']) && isset($_POST['Nationalte']) && isset($_POST['Civilite']) && isset($_POST['Sexe']) && isset($_POST['NombreEnfants']) && isset($_POST['DateEmbouche']) && isset($_POST['Adresse']) && isset($_POST['Email']) && isset($_POST['Telephone']) && isset($_POST['Fonction']) && isset($_POST['Division']) && isset($_POST['Section']) && isset($_POST['DateObtentionEchelons']) && isset($_POST['mdp'])){
 
    $inscription = new inscription($_POST['Codecategorie'], $_POST['IDservice'],$_POST['Matriculeagent'], $_POST['Nom'], $_POST['Prenom'], $_POST['DateNaissance'], $_POST['LieuNaissance'], $_POST['Nationalte'], $_POST['Civilite'],$_POST['Sexe'], $_POST['NombreEnfants'], $_POST['DateEmbouche'], $_POST['Adresse'], $_POST['Email'], $_POST['Telephone'], $_POST['Fonction'], $_POST['Division'], $_POST['Section'], $_POST['DateObtentionEchelons'], $_POST['mdp']);{
      $reussi=$inscription->ajout();
      
      if($reussi){
        header("location:afficher_agents.php");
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
                              Enregistrement des agents
              </header>
              <div class="panel-body">
                <div class="form">
                  <form class="form-validate form-horizontal" id="feedback_form" method="post" action="">
                  
                    <div class="form-group ">
                      <label for="Codecategorie" class="control-label col-lg-2">Codecategorie<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="text" name="Codecategorie" required class="form-control" placeholder="Veuillez entre le code de la categorie" id="Codecategorie">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="IDservice" class="control-label col-lg-2">IDservice<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="text" name="IDservice" required class="form-control" placeholder="Veuillez entre l'identifiant du service" id="IDservice">
                      </div>
                    </div>
                    <div class="form-group ">
                    <label for="Matriculeagent" class="control-label col-lg-2">Matriculeagent<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="text" name="Matriculeagent" required class="form-control" placeholder="Veuillez entre votre Matricule" id="Matriculeagent">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Nom" class="control-label col-lg-2">Nom<span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="text" name="Nom" required class="form-control" placeholder="Veuillez entre votre Nom" id="Nom">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Prenom" class="control-label col-lg-2">Prenom<span class="required">*</span></label>
                      <div class="col-lg-10">
                      <input type="text" class="form-control" required name="Prenom" placeholder="votre Prenom" id="Prenom">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="DateNaissance" class="control-label col-lg-2">DateNaissance <span class="required">*</span></label>
                      <div class="col-lg-10">
                      <input type="date" class="form-control" required name="DateNaissance" placeholder="votre DateNaissance" id="DateNaissance">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="LieuNaissance" class="control-label col-lg-2">LieuNaissance <span class="required">*</span></label>
                      <div class="col-lg-10">
                        <input type="text" required class="form-control" name="LieuNaissance" placeholder="Entrer votre Lieu de naissance" id="LieuNaissance">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Nationalte" class="control-label col-lg-2">Nationalte</label>
                      <div class="col-lg-10">
                      <select class="form-control" required name="Nationalte" id="Nationalte">
                      <option value="Nigerien">Nigerien</option>
                      <option value="Togolais">Togolais</option>
                      <option value="Americain">Americain</option>
                      <option value="Canadien">Canadien</option>
                      <option value="Ivorien">Ivorien</option>
                      <option value="Beninois">Beninois</option>
                    </select>
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Civilite" class="control-label col-lg-2">Civilite</label>
                      <div class="col-lg-10">
                      <select class="form-control" required name="Civilite" id="Civilite">
                      <option value="Celibataire">Celibataire</option>
                      <option value="Marier">Marier</option></select>
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Sexe" class="control-label col-lg-2">sexe</label>
                      <div class="col-lg-10">
                      <select class="form-control" required name="Sexe" id="Sexe">
                      <option value="masculin">masculin</option>
                      <option value="feminin">feminin</option></select>
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="NombreEnfants" class="control-label col-lg-2">NombreEnfants</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="NombreEnfants" placeholder="Veuillez entre votre NombreEnfants" id="NombreEnfants">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="DateEmbouche" class="control-label col-lg-2">DateEmbouche</label>
                      <div class="col-lg-10">
                      <input type="date"  class="form-control" name="DateEmbouche" placeholder="Veuillez entre votre date d'embouche" id="DateEmbouche">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Adresse" class="control-label col-lg-2">Adresse</label>
                      <div class="col-lg-10">
                      <select class="form-control" required name="Adresse" id="Adresse">
                      <option value="Goudel">Goudel</option>
                      <option value="Gamkalle">Gamkalle</option>
                      <option value="Bobiel">Bobiel</option>
                      <option value="Saga">Saga</option>
                      <option value="Plateau">Plateau</option>
                      <option value="Sonuci">Sonuci</option></select>
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Email" class="control-label col-lg-2">Email</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="Email" placeholder="Veuillez entre votre e-mail" id="Email">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="Telephone" class="control-label col-lg-2">Telephone</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="Telephone" placeholder="Veuillez entre votre nurero" id="Telephone">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Fonction" class="control-label col-lg-2">Fonction</label>
                      <div class="col-lg-10">
                      <select class="form-control" required name="Fonction" id="Fonction">
                      <option value="Informaticien">Informaticien</option>
                      <option value="Gestionnaire">Gestionnaire</option>
                      <option value="Comptable">Comptable</option>
                      <option value="Secretaire">Secretaire</option>
                      <option value="Administrateur">Administrateur</option>
                      <option value="Banquier">Banquier</option></select>
                      </select>
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Division" class="control-label col-lg-2">Division</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="Division" placeholder="Veuillez entre votre division" id="Division">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="Section" class="control-label col-lg-2">Section</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="Section" placeholder="Veuillez entre votre section" id="section">
                      </div>
                    </div>
                    <div class="form-group ">
                      <label for="DateObtentionEchelons" class="control-label col-lg-2">DateObtentionEchelons</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="DateObtentionEchelons" placeholder="Veuillez entre votre date d'obtention echelons" id="DateObtentionEchelons">
                      </div>
                    </div>
                      <div class="form-group ">
                      <label for="mdp" class="control-label col-lg-2">mdp</label>
                      <div class="col-lg-10">
                      <input type="text"  class="form-control" name="mdp" placeholder="Veuillez entre votre mot de passe" id="mdp">
                      </div>
                    </div>
                    <input class="btn btn-success" type="submit" value="Enregistrer">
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
          <!--
            All the links in the footer should remain intact.
            You can delete the links only if you purchased the pro version.
            Licensing information: https://bootstrapmade.com/license/
            Purchase the pro version form: https://bootstrapmade.com/buy/?theme=NiceAdmin
          -->
        </div>
      </div>
    </section>
    <!--main content end-->
  </section>
  <!-- container section start -->

  <!-- javascripts -->
  <script src="../js/jquery.js"></script>
  <script src="../js/jquery-ui-1.10.4.min.js"></script>
  <script src="../js/jquery-1.8.3.min.js"></script>
  <script type="text/javascript" src="../js/jquery-ui-1.9.2.custom.min.js"></script>
  <!-- bootstrap -->
  <script src="../js/bootstrap.min.js"></script>
  <!-- nice scroll -->
  <script src="../js/jquery.scrollTo.min.js"></script>
  <script src="../js/jquery.nicescroll.js" type="text/javascript"></script>
  <!-- charts scripts -->
  <script src="../assets/jquery-knob/js/jquery.knob.js"></script>
  <script src="../js/jquery.sparkline.js" type="text/javascript"></script>
  <script src="../assets/jquery-easy-pie-chart/jquery.easy-pie-chart.js"></script>
  <script src="../js/owl.carousel.js"></script>
  <!-- jQuery full calendar -->
  <script src="../js/fullcalendar.min.js"></script>
    <!-- Full Google Calendar - Calendar -->
    <script src="../assets/fullcalendar/fullcalendar/fullcalendar.js"></script>
    <!--script for this page only-->
    <script src="../js/calendar-custom.js"></script>
    <script src="../js/jquery.rateit.min.js"></script>
    <!-- custom select -->
    <script src="../js/jquery.customSelect.min.js"></script>
    <script src="../assets/chart-master/Chart.js"></script>

    <!--custome script for all page-->
    <script src="../js/scripts.js"></script>
    <script src="../js/script.js"></script>
    <!-- custom script for this page-->
    <script src="../js/sparkline-chart.js"></script>
    <script src="../js/easy-pie-chart.js"></script>
    <script src="../js/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="../js/jquery-jvectormap-world-mill-en.js"></script>
    <script src="../js/xcharts.min.js"></script>
    <script src="../js/jquery.autosize.min.js"></script>
    <script src="../js/jquery.placeholder.min.js"></script>
    <script src="../js/gdp-data.js"></script>
    <script src="../js/morris.min.js"></script>
    <script src="../js/sparklines.js"></script>
    <script src="../js/charts.js"></script>
    <script src="../js/jquery.slimscroll.min.js"></script>
    <script>
      //knob
      $(function() {
        $(".knob").knob({
          'draw': function() {
            $(this.i).val(this.cv + '%')
          }
        })
      });

      //carousel
      $(document).ready(function() {
        $("#owl-slider").owlCarousel({
          navigation: true,
          slideSpeed: 300,
          paginationSpeed: 400,
          singleItem: true

        });
      });

      //custom select box

      $(function() {
        $('select.styled').customSelect();
      });

      /* ---------- Map ---------- */
      $(function() {
        $('#map').vectorMap({
          map: 'world_mill_en',
          series: {
            regions: [{
              values: gdpData,
              scale: ['#000', '#000'],
              normalizeFunction: 'polynomial'
            }]
          },
          backgroundColor: '#eef3f7',
          onLabelShow: function(e, el, code) {
            el.html(el.html() + ' (GDP - ' + gdpData[code] + ')');
          }
        });
      });
    </script>

</body>

</html>

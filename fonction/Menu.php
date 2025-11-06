<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title> Menu</title>
        <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
        <link  href="css/bootstrap-theme.css" rel="stylesheet" >
        <link  href="css/bootstrap.min.css" rel="stylesheet" >
        <link  href="css/elegant-icons-style.css" rel="stylesheet" >
        <link  href="css/style-responsive.css" rel="stylesheet" >
        <link rel="stylesheet" type="text/css" href="Menu.css">
<script>
    function showmenu(menu) {
if (menu.style.display == 'none') menu.style.display = 'block';
else menu.style.display = 'none';
}
 </script>
        
            </head>
            <body>
                <div class="wrapper">
                    <div class="SOMAIR" id="sidebar" class="nav-collapse" >
                        <h2>SOMAIR </h2>
                        <ul class="sidebar-menu">
                            <li><a class="active" href="Accueil"><i class="glyphicon glyphicon-home"></i>Accueil</a></li>
                            <li><a href="Recrutement" ><i class="glyphicon glyphicon-pencil"></i>Recrutement
    
                        <ul id="Recrutement" style="display:none;">
                            <li><a href= "Recrutement.php">Candidature</a></li>
                            <li><a href= "afficher_recrutement.php">liste des candidats</a></li>
        
                        </a></li></ul>
                           
                        <li><a href="Agents"><i class="glyphicon glyphicon-user"></i>Agents
                      <ul id="Agents.php" style="display:none;">
                            <li><a href= "Agents.php">Enregistrer</a></li>
                            <li><a href= "afficher_agents.php">liste des agent</a></li>
                        </a></li></ul>

                            <li><a href="Conges"><i class="glyphicon glyphicon-pencil"></i>Conges
                        <ul id="Conges.php" style="display:none;">
                            <li><a href= "Conges.php">Demande conges</a></li>
                            <li><a href= "afficher_conges.php">confirmation</a></li>
                        </a></li></ul>

                            <li><a href="Type-permissions"><i class="glyphicon glyphicon-pencil"></i>Type-permissions
                        <ul id="Type-permissions.php" style="display:none;">
                            <li><a href= "Type-Permissions.php">Demande permissions</a></li>
                            <li><a href= "afficher_Type-Permissions.php">confirmation</a></li>
                        </a></li></ul>
                            <br>
                            <li><a href="Deconnexion.php"><i class="glyphicon glyphicon-"></i>Se deconnecter</a></li></br>
                         </ul>
                         </div>
                          <div class="main_content">
                          <div class="header" >Bienvenue sur l'application de gestion du personnel</div>
                            <div class="info">
                            
</body>
</html>


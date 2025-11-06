<?php   
  include_once 'connexion_bdd.php';
  include_once 'connexion1.class.php';
  

    if (isset($_POST['Email']) && isset($_POST['Mdp'])) {
      $connexion = new connexion($_POST['Email'], $_POST['Mdp']);
      $verif = $connexion->verif();
      if ($verif=='ok') {
        if ($connexion->CreeSession()) {
          header('Location:accueil.php');
        }else {
          $erreur = 'Une erreur s\'est produite';
        }
        
      }else {
        $erreur = $verif;
      }

    }
    ?>



<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Formulaire</title>
        <link rel="stylesheet" type="text/css" href="bootstrap/CSS/bootstrap.css">
        <style type="text/css">
        body{
    background:rgb(126, 150, 177);
}
        .contenainer{
             margin-top: 100px;
             margin-left: 400px;
             margin-right: 400px; 
             margin-inline: 400px;
             background-image:url(imag-boss/maison-uranuim.jpg) ; 
        }
        h2{ 
            text-align: center;
            color:black;
            color: blue;
        }
        .well{
            background: #fff;
            border: none;
            border-radius: 5px/5px;
            box-shadow: 0px 0px 5px 5px  rgb(96, 119, 187);
        }
        label{
        color: blue;
        font-family: 'Times New Roman', Times, serif;
        font-size: 18px;
        font-style: italic;
    
    }
        .center{
        text-align: center;
        justify-content: center;
       }
       
        footer{
        color: orange;
        font-size: 20px;
        font-style: italic;
        font-family: 'Times New Roman', Times, serif;
        padding-bottom: 20px;
        text-align: center;
     
        }
       
          
        
        
        </style>
    </head>
<body >

    <div class="contenainer">
        <div class="text-center"></div>
            
            <div class="row">
              <form class="well"  action ="login1.php" method="post">
              <h2> Authentification</h2>
                <div class="form-group">
                    
                        <label>login</label>
                    <input type="email" name="Email" class="form-control">
                </div>
                <div class="form-group">
                    
                        <label>password</label>
                    <input type="password" name="Mdp" class="form-control">
                </div>
                <div class="center">
                <button class="btn btn-primary">Se connecter</button>
      </div>
      <br>
                <footer> vous n'avez pas de compte? Cliquer ici pour <a href="Inscrire.php"> S'inscrire</a></footer>   
            </form>
        </div>
    </div>
</body>
</html>

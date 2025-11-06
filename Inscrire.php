
<?php  

include_once 'connexion_bdd.php';
include_once 'Inscrire_inscription.php'; 
if (isset($_POST['Nom']) && isset($_POST['Email']) && isset($_POST['Mdp']) && isset($_POST['Roles'])){
 
 $inscription = new inscription($_POST['Nom'],$_POST['Email'], $_POST['Mdp'], $_POST['Roles']);{
   $reussi=$inscription->ajout();
   
   if($reussi){
     header("location:login1.php");
   }
   
   else {
     $erreur='une erreur s\'est produite';
   }
 }
}
?>

 

 <!--Html-->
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
            
        }
        h2{ 
            text-align: center;
            color:black;
            color:blue;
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
       </style>
    </head>
<body >

    <div class="contenainer">
        <div class="text-center"></div>
            <div class="row">
              <form class="well"  action ="Inscrire.php" method="post">
                          <h2> Inscriptions des utilisateurs</h2>
          
           <div class="panel-body"> </div>
             <div class="form">
               <form class="form-validate form-horizontal" id="feedback_form" method="post" action="">
               <div class="form-group">
                    
                        <label>Nom</label>
                    <input type="text" name="Nom" required class="form-control" placeholder="entrer votre nom">
                </div>
                <div class="form-group">
                    
                        <label>Email</label>
                    <input type="Email" name="Email"  required class="form-control" placeholder="entrer votre email">
                </div>
                <div class="form-group">
                    
                        <label>Password</label>
                    <input type="password" name="Mdp" required class="form-control" placeholder="entre votre mot de pass">
                </div>
                <div class="form-group">
                    
                    <label>Roles</label>
                <input type="Text" name="Roles" required class="form-control" placeholder="entre votre role">
            </div>
                 <div class="center">
                <button type="submit" class="btn btn-primary">S'inscrire</button>
               </div>
                 </form>
                </div>
              </div>
            </section>
          </div>
        </div>
     

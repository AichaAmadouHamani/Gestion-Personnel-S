<?php
    function bdd(){
        try{
            $pdo_options[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
            $bdd = new PDO('mysql:host=localhost;dbname=gp','root', '',$pdo_options);
            // $bdd = new PDO('mysql:host=localhost;dbname=id4489924_dmn','id4489924_hadiza000w', 'hadiza000w@123',$pdo_options);
        } catch (Exception $e){
            die('Erreur :'.$e->getMessage());
        }
        return $bdd;
    }

?>

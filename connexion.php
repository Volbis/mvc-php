<?php
    try{
        $connect=new
        pdo('mysql:host=localhost;dbname=mvc-php','root','');
    }catch(Exception $e){
        die('Erreur:'.$e->getMessage());
    }
?> 
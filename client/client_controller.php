<?php
    require_once('../connexion.php');
    require_once('client_model.php');
    $clientModel = new Client($connect);
    $clients = $clientModel->getAll();
    require('client_view.php');
?> 
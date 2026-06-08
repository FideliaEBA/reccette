<?php
include 'controllers/recipecontrollers.php';
$page= isset($_GET['action'])? $_GET['action'] : 'form';
$cont = new control();
switch($page){
    case 'form':
        $cont->trait();
        break;
    case 'liste':
        $cont->redd();
        break;
}


 
 
?>

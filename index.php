<?php
if($_SERVER['REQUEST_METHOD']=='GET'){
  include "view_login.php";
}
elseif($_SERVER['REQUEST_METHOD']=='POST'){
  switch($_POST['page']){
    case 'dashboard': //perform dashboard operations then display page
    $controller->dashboard();
    include "view_dashboard"; break;
    case 'insert': //show the inputing page
    $controller->insert();
    include "view_insert.php"; break;
    default: echo "error occurred<br/><a href=$_SERVER['PHP_SELF']>Home</a>";
  }
}
?>

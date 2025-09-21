<?php
include_once "controller/controller.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//main controller
if(!empty($_GET["controller"]) && !empty($_SESSION["username"])){
   
    $key=$_GET["controller"];
    
    $obj=new controller();
    $result= $obj->$key();
}
//it used when user click logout it will display login page
else if(isset($_GET["controller"]) && $_GET["controller"] == "logout"){
    include "view/login_view.php";
}

//controller used check only login request
else{
include "view/login_view.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $obj=new controller();
    $obj->login();
}


}
?>
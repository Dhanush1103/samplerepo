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
//used when user press logout it display login page
else if(isset($_GET["controller"]) && $_GET["controller"] == "logout"){
    include "view/login_view.php";
}
//used when user press signup it will display sign in page
else if(isset($_GET["controller"]) && $_GET["controller"] == "singup"){
    include "view/singup_view.php";
    $obj=new singup();
    $obj->singup();
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $obj=new controller();
    $obj->singup();
}    
}
//it used intinally to validate login
else{
include "view/login_view.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $obj=new controller();
    $obj->login();
}


}
?>
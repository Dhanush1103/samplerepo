<?php
session_start();
include_once __DIR__ . "/../model/model.php";
//sub controller
class controller {
    //login
    public function login(): void {
        
      $data=$_POST;
      $obj=new model();
      $result=$obj->login($data);
      if($result==true){
           header("Location:". $_SERVER['PHP_SELF']."?controller=search");
      }
      else{
       echo "<script>alert('Please Check Username and Password'); window.location.href='index.php';</script>";
       
      }
}

//logout
public function logout(){
        
        $obj=new model();
       $result=$obj->logout();
       if($result=="done"){
   
           header("Location: index.php?controller=logout"); 
       }
    }
//search
public function search(): void {
        
        ini_set("display_errors",0);
        $search=$_POST["result"];
        $obj = new model();
        $result = $obj->search($search);

        include_once __DIR__ . "/../view/search_view.php";
        $obj1 = new search_view();
        $obj1->design($result);
    }
//singup
public function singup(): void {
        include_once __DIR__ . "/../view/singup_view.php";
           $obj1=new singup;
           $obj1->singup();

        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $data=$_POST;
             $obj=new model();
            $obj->singup($data);
            header("location:http://localhost:8080/mvc_music/user/?controller=search");
        }   
       
       
    }





}


   

?>
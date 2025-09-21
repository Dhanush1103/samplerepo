<?php
session_start();
include_once __DIR__ . "/../model/model.php";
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





//insert_album
public function insert(): void {


if($_SERVER["REQUEST_METHOD"]=="POST"){
        $data=$_POST;
    $obj = new model();
    $result= $obj->insert($data);
    $_SESSION["id"]=$result;

    
    header("location:http://localhost:8080/mvc_music/admin/?controller=insert_song"); 


}
else{
        $model = new Model();
    $languages = $model->getLanguages();
    include 'view/insert_view.php';
    $obj=new insert_song();
    $obj->song($languages);
}
    
    


}

//insert_song
public function insert_song(){


if($_SERVER["REQUEST_METHOD"]=="POST"){


        $data=$_POST;
        $obj1 = new model();
        $result=$obj1->insert_song($_SESSION["id"],$data); 
        if($result=="done"){
        header("location:http://localhost:8080/mvc_music/admin/?controller=insert_song");
        }
}else{
    include __DIR__ . "/../view/insert_song.php"; 
        $model = new Model();
    $genres = $model->getGenres();
    $role=$model->getRoles();
    $artists=$model->getArtists();
    include 'view/insert_view.php';
    $obj=new insert_song_view();
    $obj->song($genres, $role, $artists);
}
        
    
    


}

//update
public function update(): void {

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $postcount = count($_POST);

if($postcount==1){
        include_once __DIR__ . "/../view/update_view.php";
    
    $obj1 = new update_view();
    $obj1->design();
}else{
    $data=$_POST;
    $obj = new model();
        $obj->update($data);
}
    
    
    }

    
    
        
    
}

//delete
public function delete(): void {
    
    $data=$_POST;
    $obj = new model();
        $obj->delete($data);

    
}




//for view page
public function insert_song_view() {
    $model = new Model();
    $genres = $model->getGenres();
    $roles = $model->getRoles();
    $artists = $model->getArtists();

    insert_song_view::song($genres, $roles, $artists);
}

}




?>
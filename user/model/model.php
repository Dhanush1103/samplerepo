<?php
 include __DIR__ . '/../database/connection.php';   
class model extends dbconnect{ //extended class to use database

 public function __construct(){
    $this->connect=dbconnect::connect();
 }   

//login
public function login($data){



$username=$data["user"];
$password=$data["password"];




$stmt=$this->connect->query( "SELECT * FROM users_login WHERE user_name = '$username' AND user_password = '$password'"); 
$rowcount=$stmt->rowCount();
if ($rowcount == 1) {
    
    session_start();
    $_SESSION['username']=$username;
  return true;
}
else{
    return false;
}
    }

//logout
public function logout(){
      session_start();

session_unset(); 
session_destroy(); 
setcookie(session_name(),"",time()+0,"/");
return "done";
    }

//search
//it used to search particular result
public function search($search) {
    

    $query = "
        SELECT 
            a.album_id,
            s.song_id,
            s.song_name,
            s.song_duration,
            s.audio_path,
            a.album_name,
            g.genre,
            l.language,
            GROUP_CONCAT(ar.artist_name) AS artists,
            GROUP_CONCAT(r.role) AS roles
        FROM songs s
        INNER JOIN albums a ON s.r_album_id = a.album_id
        INNER JOIN genre g ON s.genre_id = g.genre_id
        INNER JOIN language l ON a.r_language_id = l.language_id
        INNER JOIN song_artists sa ON s.song_id = sa.song_id
        INNER JOIN artists ar ON sa.artist_id = ar.artist_id
        INNER JOIN roles r ON sa.r_role = r.role_id
        WHERE 
            s.song_name LIKE :search
            OR ar.artist_name LIKE :search
            OR g.genre LIKE :search
            OR l.language LIKE :search
            OR a.album_name LIKE :search
        GROUP BY s.song_id
    ";

    $stmt = $this->connect->prepare($query);
    $searchTerm = "%$search%";
    $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
    $stmt->execute();

    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $results;
}
//singup
//it used when new user craeting login
public function singup($data){
        
$user = $data['user'];
$pass = $data['password'];
$email = $data['email'];

$sql="insert into users_login (user_name,user_password,user_email) values(?,?,?)";
$stmt=$this->connect->prepare($sql);
$stmt->bindParam(1,$user);
$stmt->bindParam(2,$pass);
$stmt->bindParam(3,$email);
$stmt->execute();

    return "done";
    }


}




?>
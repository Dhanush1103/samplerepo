<?php

class singup{
public function singup(){
        ?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="stylesheet" href="assests/css/stylesheet.css">
</head>
<link rel="stylesheet" href="http://localhost:8080/mvc_music/user/assests/css/common.css">
 <link rel="stylesheet" href="http://localhost:8080/mvc_music/user/assests/css/singup.css">
<body>
<div class="header_singup">
        <h1 style="display:inline-block; padding: 40px; ">"TAKE THE NEXT STEP -- JOIN US TODAY"</h1>
</div>
<div class="ent">
    <form  method="post" class="form" action="http://localhost:8080/mvc_music/user/?controller=singup">
        
        <label for ="user" >NAME</label>
        <input type="text" name="user" placeholder="Enter username" class="input">
        <br>
        <label for ="password" >PASSWORD</label>
        <input type="text" name="password" placeholder="Enter password" class="input">
        <br>
        <label for ="email" >EMAIL</label>
        <input type="text" name="email" placeholder="Enter email" class="input">
        <br>
        <button class="entrybutton">SIGN UP</button>
    </form>
</div>   
<div class="foot">
    <p>www.musicgallery.com</p>
</div>
</body>
</html>

<?php
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="stylesheet" href="http://localhost:8080/mvc_music/user/assests/css/common.css">
<link rel="stylesheet" href="http://localhost:8080/mvc_music/user/assests/css/login.css">
</head>
<body>
<div class="header_login">
        <h1 style="display:inline-block; padding: 40px; ">LOG IN TO SOUNDTRACK!</h1>
</div>
<div class="login">

 <form method="post" action="http://localhost:8080/mvc_music/user/?controller=login">

    <label for="user">USERNAME</label>
    <input type="text" name="user" placeholder="Enter Username" required class="input">
    <br>

    <label for="password">PASSWORD</label>
    <input type="password" name="password" placeholder="Enter password" required class="input">
    <br>
   
 
    
    <button type="submit" class="entrybutton">Continue</button>

</form>

</div>
<div class="foot">
  <p>Don't have an account? <a href="http://localhost:8080/mvc_music/user/?controller=singup">Sign Up</a></p>
</div>

</body>
</html>
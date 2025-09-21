<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/common.css">
<link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/index.css">
</head>
<body>

   <div class="header">
<?php
  include "header.php";
  $obj=new header();
  $obj->header();
?>
</div>
<div class="user_entry">
<h1>SEARCH</h1>
    <form action="http://localhost:8080/mvc_music/admin/?controller=search" method="post">
       <label for ="result" ></label>
       <input type="text" name="result" placeholder="Pick your mood, play your music" class="input">
    </form>
</div>
</body>
</html>

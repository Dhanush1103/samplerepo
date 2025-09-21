





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="http://localhost:8080/mvc_music/user/assests/css/common.css">
    <link rel="stylesheet" href="http://localhost:8080/mvc_music/user/assests/css/entrystyle.css">

</head>
<body>
    <?php

class search_view{


    public function design($stmt){
        include_once "search_index.php";
       ?>

 

          <center>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>SONG NAME</th>
                <th>ALBUM</th>
                <th>GENRE</th>
                <th>LANGUAGAE</th>
                <th>ARTIST NAME</th>
                <th>ROLE</th>
                <th>DURATION</th>
                <th>YOUR TRACKS</th>
                
            </tr>
        </thead>
        <tbody>
        <?php
        foreach ($stmt as $a) {
            ?>
            <tr>
                <td><?php echo $a["song_name"]; ?></td>
                <td><?php echo $a["album_name"]; ?></td>
                <td><?php echo $a["genre"]; ?></td>
                <td><?php echo $a["language"]; ?></td>
                <td><?php echo $a["artists"]; ?></td>
                <td><?php echo $a["roles"]; ?></td>
                <td><?php echo $a["song_duration"]; ?></td>
                <td><a href="<?php echo $a['audio_path']; ?>" target="_blank">PLAY</a></td>
              
               
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    </center>
<div class="footer">

  <?php
  include "footer.php";
  $obj=new footer();
  $obj->footer();
?> 
</div>
        
        <?php
    }
}

?>



</body>
</html

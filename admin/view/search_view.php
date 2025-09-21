





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/common.css">
    <link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/entrystyle.css">

</head>
<body>
    <?php

class search_view{


    public function design($stmt){
        include_once "search_index.php";
       ?>

 
<a class="insert" href="http://localhost:8080/mvc_music/admin/?controller=insert">ADD NEW SONG</a>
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
                <th>YOUR TRACK'S</th>
                <th>ACTION</th>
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
                 <td>
                    <div >
                        <form method="post" action="http://localhost:8080/mvc_music/admin/?controller=update">
                            <input type="hidden" name="album_id" value="<?php echo $a["album_id"]; ?>">
                            <button type="submit" class="update">UPDATE</button>
                        </form>
                    </div>
                
                    <div >
                        <form method="post" action="http://localhost:8080/mvc_music/admin/?controller=delete">
                            <input type="hidden" name="song" value="<?php echo $a["song_id"]; ?>">
                            <button type="submit" class="delete">DELETE</button>
                        </form>
                    </div>
                </td>
               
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

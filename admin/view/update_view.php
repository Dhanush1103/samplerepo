<?php



class update_view{
    public function design(){
        $album_id = $_POST['album_id'] ;
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Update Song and Album</title>
<link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/common.css">
<link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/update.css" />
</head>
<body>
   <div class="header">
<?php
  include "header.php";
  $obj=new header();
  $obj->header();
?>
</div>
<div class="admin">
    <form method="POST">

        <input type="hidden" name="album_id" value="<?php echo htmlspecialchars($album_id); ?>">

        <label for="album_name">New Album Name:</label>
        <input type="text" id="album_name" name="album_name" required><br>

        <label for="released_year">New Released Year:</label>
        <input type="number" id="released_year" name="released_year" required><br>

        <label for="new_song_name">New Song Name:</label>
        <input type="text" id="new_song_name" name="new_song_name" required><br>

        <label for="duration">New Duration:</label>
        <input type="text" id="duration" name="duration" required><br>

        <label for="audio_path">New Audio Link:</label>
        <input type="text" id="audio_path" name="audio_path"><br>

        <button type="submit">Update Song</button>
    </form>
</div>
<div class="footer">

  <?php
  include "footer.php";
  $obj=new footer();
  $obj->footer();
?> 
</div>
</body>
</html>

        <?php
    }
}
?>


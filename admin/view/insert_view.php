<?php

class insert_song{
    public function song($languages){

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Insert Song</title>
    <link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/common.css">
    <link rel="stylesheet" href="http://localhost:8080/mvc_music/admin/assests/css/insert.css">
</head>
<body>
    <div class="header">
       <?php
  include "header.php";
  $obj=new header();
  $obj->header();
?>
    </div>
<div>
 <form method="POST" action="http://localhost:8080/mvc_music/admin/?controller=insert">
        <label for="album_name">Album Name</label>
        <input type="text" id="album_name" name="album_name" required><br><br>

        <label for="released_year">Released year</label>
        <input type="number" id="released_year" name="released_year" required><br><br>

        <label for="r_language_id">Language</label>
        <select name="r_language_id" id="r_language_id" required>
            <option value="">SELECT LANGUAGE</option>
            <?php foreach ($languages as $language) { ?>
                <option value="<?= htmlspecialchars($language['language_id']) ?>">
                    <?= htmlspecialchars($language['language']) ?>
                </option>
            <?php } ?>
        </select><br><br>

        <button type="submit">CONFIRM</button>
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

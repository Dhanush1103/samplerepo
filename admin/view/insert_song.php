<?php
class insert_song_view {
    public static function song($genres, $roles, $artists) {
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
       $obj = new header();
       $obj->header();
       ?>
    </div>

    <form method="POST" action="http://localhost:8080/mvc_music/admin/?controller=insert_song">
        <label for="song_name">Song Name</label>
        <input type="text" id="song_name" name="song_name" required><br><br>

        <label for="genre_id">Genre</label>
        <select name="genre_id" id="genre_id" required>
            <option value="">SELECT GENRE</option>
            <?php foreach ($genres as $genre) { ?>
                <option value="<?= htmlspecialchars($genre['genre_id']) ?>"><?= htmlspecialchars($genre['genre']) ?></option>
            <?php } ?>
        </select><br><br>

        <label for="duration">Duration</label>
        <input type="text" id="duration" name="duration" required><br><br>

        <label for="audio_path">Audio Link</label>
        <input type="text" id="audio_path" name="audio_path"><br><br>

        <?php foreach ($roles as $role) { ?>
            <label for="role_<?= $role['role_id'] ?>"><?= htmlspecialchars($role['role']) ?></label>
            <select name="role_<?= $role['role_id'] ?>" id="role_<?= $role['role_id'] ?>" required>
                <option value="">SELECT <?= strtoupper(htmlspecialchars($role['role'])) ?></option>
                <?php foreach ($artists as $artist) { ?>
                    <option value="<?= htmlspecialchars($artist['artist_id']) ?>"><?= htmlspecialchars($artist['artist_name']) ?></option>
                <?php } ?>
            </select><br><br>
        <?php } ?>

        <button type="submit">CONFIRM</button>
    </form>

    <div class="footer">
        <?php
        include "footer.php";
        $obj = new footer();
        $obj->footer();
        ?>
    </div>
</body>
</html>
<?php
    }
}
?>

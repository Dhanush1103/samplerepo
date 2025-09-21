<?php
include __DIR__ . '/../database/connection.php';
include __DIR__ . '/../database/database_query.php';

class model extends Query {

public function __construct() {
    $this->connect = dbconnect::connect(); //used for database connection
}

// login
//used static fucntion in Query class so without creating object i called all fucntion
public function login($data) {
    $username = $data["user"];
    $password = $data["password"];

    $sql = Query::select("admins_login", "*", "user_name = :user AND user_password = :pass"); //calling select function from Query class
    $stmt = $this->connect->prepare($sql);
    $stmt->execute([
        'user' => $username,
        'pass' => $password
    ]);

    if ($stmt->rowCount() == 1) {
        session_start();
        $_SESSION['username'] = $username;
        return true;
    }
    return false;
}

// logout
public function logout() { //this is fucntion will destory session and cookies
    session_start();
    session_unset();
    session_destroy();
    setcookie(session_name(), "", time() - 3600, "/");
    return "done";
}

// search
public function search($search) { //used for search particular information from database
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
    $stmt->execute(['search' => "%$search%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// insert album
public function insert($data) { //it is used for insert song after inserting it will return album id to controller
    $sql = Query::inserts("albums", $data); 
    $stmt = $this->connect->prepare($sql);
    $stmt->execute($data);
    return $this->connect->lastInsertId();
}

// insert song
public function insert_song($album_id, $data) { //using received album id from insert fucntion here i can insert many songs using same id
    $songData = [
        'song_name' => $data['song_name'],
        'r_album_id' => $album_id,
        'genre_id' => $data['genre_id'],
        'song_duration' => $data['duration'],
        'audio_path' => $data['audio_path']
    ]; //updatebdata

    $sql = Query::inserts("songs", $songData); //calling insert fucntion from Query class
    $stmt = $this->connect->prepare($sql);
    $stmt->execute($songData);

    $song_id = $this->connect->lastInsertId();

    $artist_sql = "insert into song_artists (song_id, artist_id, r_role) VALUES (?, ?, ?), (?, ?, ?), (?, ?, ?)";
    $stmt2 = $this->connect->prepare($artist_sql);
    $stmt2->execute([
        $song_id, $data['role_1'], 1,
        $song_id, $data['role_2'], 2,
        $song_id, $data['role_3'], 3
    ]);

    return "done";
}

// update album and song
public function update($data) { //it recive album id from button to controller ,controller will send that it using that function will happen
    $sql = Query::select("albums", "*", "album_id = ?");
    $stmt = $this->connect->prepare($sql);
    $stmt->execute([$data['album_id']]);

    if ($stmt->rowCount() > 0) {
        // Update album
        $albumUpdateData = [
            'album_name' => $data['album_name'],
            'released_year' => $data['released_year'],
            'album_id' => $data['album_id']
        ];
        $sql1 = Query::updates("albums", ['album_name', 'released_year'], "album_id = :album_id");
        $stmt1 = $this->connect->prepare($sql1);
        $stmt1->execute($albumUpdateData);

        // Update songs 
        $songupdatedata = [
            'song_name' => $data['new_song_name'],
            'song_duration' => $data['duration'],
            'audio_path' => $data['audio_path'],
            'album_id' => $data['album_id']
        ];
        $sql2 = Query::updates("songs", ['song_name', 'song_duration', 'audio_path'], "r_album_id = :album_id");
        $stmt2 = $this->connect->prepare($sql2);
        $stmt2->execute($songupdatedata);

        echo "<script>alert('Updated Successfully'); window.location.href='index.php?controller=search';</script>";
    }
}

// delete song
public function delete($data) {
    $sql = Query::deletes("songs", "song_id = :song_id");
    $stmt = $this->connect->prepare($sql);
    $stmt->execute(['song_id' => $data["song"]]);
    echo "<script>alert('Deleted Successfully'); window.location.href='index.php?controller=search';</script>";
}

// data for view part
public function getLanguages() {
    $sql = Query::select("language", ["language_id", "language"]);
    $stmt = $this->connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchall();
}

public function getGenres() {
    $sql = Query::select("genre", ["genre_id", "genre"]);
    $stmt = $this->connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchall();
}

public function getRoles() {
    $sql = Query::select("roles", ["role_id", "role"]);
    $stmt = $this->connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchall();
}

public function getArtists() {
    $sql = Query::select("artists", ["artist_id", "artist_name"]);
    $stmt = $this->connect->prepare($sql);
    $stmt->execute();
    return $stmt->fetchall();
}
}
?>

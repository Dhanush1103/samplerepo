<?php
require_once __DIR__ . '/connection.php';

class Query extends dbconnect {

public $connect; //connection for database

public function __construct() { //constructuctor
    $this->connect = dbconnect::connect();
}

// select_query 
public static function select($table, $columns = '*', $conditions = ''){
    if (is_array($columns)) {
        $columns = implode(", ", $columns);
    }
    $sql = "Select $columns From $table";
    if (!empty($conditions)) {
        $sql .= " WHERE $conditions";
    }
    return $sql;
}

// Insert_query
public static function inserts($table,$data){
    $columns = implode(", ", array_keys($data));
    $place = ":" . implode(", :", array_keys($data));
    return "Insert into $table ($columns) VALUES ($place)";
}

// Update_query 
public static function updates($table, $columns, $conditions) {
$setParts = [];
foreach ($columns as $col) {
    $setParts[] = "$col = :$col";
}
$set = implode(", ", $setParts);
return "Update $table SET $set WHERE $conditions";
}


// Delete_query 
public static function deletes($table,$conditions) {
    return "Delete from $table WHERE $conditions";
}
}
?>

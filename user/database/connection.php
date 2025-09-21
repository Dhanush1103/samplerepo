<?php

require "database/database_cred.php";

class dbconnect extends database_cred{  // extend from data base cofiguration to accss variable
    public function connect (){


    $this->connect =new pdo("mysql:host=".$this->host.";port=".$this->port.";dbname=".$this->dbname,$this->user,$this->pass);
    $this->connect->setAttribute(pdo::ATTR_DEFAULT_FETCH_MODE,pdo::FETCH_ASSOC); // set default fetch mode
    return $this->connect;  // return database connection
    }
}






?>
<?php

require_once "database/database_cred.php";

class dbconnect extends database_cred{ //extend clas from configuration
    public function connect (){


    $this->connect =new pdo("mysql:host=".$this->host.";port=".$this->port.";dbname=".$this->dbname,$this->user,$this->pass);
    $this->connect->setAttribute(pdo::ATTR_DEFAULT_FETCH_MODE,pdo::FETCH_ASSOC);//set default fetch mode
    return $this->connect; //it return connection
    }
}






?>
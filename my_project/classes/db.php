<?php
class Database {
   
    public function connect($host, $user, $pass, $dbname) {
        $conn = new mysqli($host, $user, $pass, $dbname);

        if ($conn->connect_error) {
            die("Ошибка подключения: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8");
        
        return $conn;
    }
}
?>
<?php

require_once __DIR__ . "/helpers.php";

class Database{
    public static $connection;

    public static function config(){
        static $config;
        if (!isset($config)) {
            $defaults = array(
                "mail_host" => "smtp.gmail.com",
                "mail_port" => 465,
                "mail_secure" => "ssl",
                "mail_user" => "",
                "mail_password" => "",
                "base_url" => "http://localhost/project",
                "support_email" => ""
            );
            $config = array_merge($defaults, require __DIR__ . "/config.php");
        }
        return $config;
    }
    public static function setUpConnection(){
        if(!isset(Database::$connection)){
            $c = Database::config();
            Database::$connection = new mysqli($c["host"], $c["user"], $c["password"], $c["name"], $c["port"]);
        }
    }

    public static function iud($q){
        Database::setUpConnection();
        Database::$connection->query($q);
    }
    public static function search($q){
        Database::setUpConnection();
        $resultset = Database::$connection->query($q);
        return $resultset;

    }

    public static function searchP($q, $types = "", $params = array()){
        Database::setUpConnection();
        $stmt = Database::$connection->prepare($q);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $resultset = $stmt->get_result();
        if ($resultset === false && $stmt->errno === 0) {
            $resultset = true;
        }
        $stmt->close();
        return $resultset;
    }
    public static function iudP($q, $types = "", $params = array()){
        Database::setUpConnection();
        $stmt = Database::$connection->prepare($q);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

?>

<?php

    class Database{
        static $host = "localhost";
        static  $username = "root";
        static $password = '';
        static $dbname = "studentattendance";
        static $connection;

        public static function connect(){
            try{
                if(self::$connection == null){
                    self::$connection = new PDO("mysql:host=".self::$host.";dbname=".self::$dbname, self::$username,self::$password);
                    return self::$connection;
                }
            }
            catch (Exception $e){
                echo $e->getMessage();
            }
            return self::$connection;
        }
        public static function disconnect(){
            self::$connection = null;
        }
    }
?>

<?php
class Database{
    private static $instance = null;
    public static function getConnection(){
        if(self::$instance === NULL){
            $host = 'localhost';
            $user = 'root';
            $pass = '';
            $db = 'manajemen_sekolah';

            self::$instance = new mysqli($host,$user, $pass,$db);
        }
        return self::$instance;
    }
}

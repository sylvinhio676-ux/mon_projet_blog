<?php
    namespace App;
    class App{
        const DB_NAME = 'blog';
        Const DB_HOST = 'localhost';
        const DB_USER = 'root';
        const DB_PASS = '';
        private static  $databases;

        public function getDatabase(){
            if(self::$databases === null){
                self::$databases = new Database(self::DB_NAME,self::DB_HOST,self::DB_USER,self::DB_PASS);
            }
            return self::$databases;

        }
    }
?>
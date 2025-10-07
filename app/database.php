<?php
    namespace App;

    use \PDO;

    class Database{
        private $db_name;
        private $db_host;
        private $db_user;
        private $db_pass;
        private $db;

        public function __construct($db_name, $db_host = 'localhost', $db_user = 'root', $db_pass ='')
        {
            $this->db_name = $db_name;
            $this->db_host = $db_host;
            $this->db_user = $db_user;
            $this->db_pass = $db_pass;
        }

        private function getPDO(){
            $db = new PDO('mysql:dbname=blog;host=localhost', 'root',''); 
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db = $db;
            return $db;
        }
 
        public function query($statement,$class_name){
            $req = $this->getPDO()->query($statement);
            $datas = $req->fetchAll(PDO::FETCH_CLASS, $class_name);
            return $datas;

        }

        public function prepare($statement, $attribute=[], $class_name=null,$one = false){
            $req = $this->getPDO()->prepare($statement);
            $req->execute($attribute);
           
            if($class_name){
                $req->setFetchMode(PDO::FETCH_CLASS, $class_name);
            }else{
                $req->setFetchMode(PDO::FETCH_ASSOC);
            }
            $datas = !$one ? $req->fetchAll() : $req->fetch();
            return $datas;

        }
    }
?>
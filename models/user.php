<?php

    class User{
        public $id;
        public $username;
        public $password;

        public function __contruct($id,$username,$password){
            $this->id = $id;
            $this->username = $username;
            $this->password = $password;
        }

        public function login($username,$password, mysqli $conn){
            $string =  "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
            return $conn->query($string);
        }


    }

    

?>
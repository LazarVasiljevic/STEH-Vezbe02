<?php

<<<<<<< HEAD
class User
{
    public $id;
    public $username;
    public $password;

    public function __construct($id, $username, $password)
    {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
    }

    public function loginUser($username, $password, mysqli $conn)
    {
        $queryStr = "SELECT * FROM user WHERE username='$username' AND password='$password'";
        return $conn->query($queryStr); //poslati upit bazi
    }
}
=======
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
>>>>>>> 9a283cbed4118132365c8209a8d0167f4af3d77f

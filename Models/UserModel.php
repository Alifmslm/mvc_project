<?php
class UserModel {
    private $conn;
    
    public function __construct() {
        $this->conn = mysqli_connect('localhost', 'root', "", "mvc_latihan", port: 80);
        
    }
    public function checkLogin($paramEmail, $paramPassword) {
        $email= mysqli_real_escape_string($this->conn, $paramEmail);
        $password= mysqli_real_escape_string($this->conn, $paramPassword);

        $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($this->conn, $query);

        return mysqli_fetch_assoc($result);
    }
}

?>
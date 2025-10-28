<?php
require_once './Models/UserModel.php';

class LoginController {
    public function handleRequest() {
        session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            # code...
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new UserModel();
            $user = $userModel->checkLogin($email, $password);

            if ($user) {
                # code...
                $_SESSION['user'] = $user;
                include './views/Dashboard.php';
            } else {
                # code...
                $error = "Login Gagal!";
                include './views/Login.php';
            }
        } else {
            # code...
            include './views/Login.php';
        }
    }
}

?>
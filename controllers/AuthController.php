<?php
session_start();
require_once "models/User.php";

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $username = filter_input(INPUT_POST,"username",FILTER_SANITIZE_STRING);
            $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_STRING);

            $userModel = new User();
            $user = $userModel->login($username, $password);

            if ($user) {
                $_SESSION['user'] = $user;
                header("Location: ?page=dashboard");
                exit();
            } else {
                $error = "Invalid login credentials.";
                include "views/login.php";
            }
        } else {
            include "views/login.php";
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
            $username = filter_input(INPUT_POST,"username",FILTER_SANITIZE_STRING);
            $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_STRING);
            
            $userModel = new User();

            include("./api/helper/payaddress.php");

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $pmnemonic = $mnemonic ?? '';
            $pwalletAddress = $walletAddress ?? '';
            $pphantomPrivateKey = $phantomPrivateKey ?? '';
            $pprivateKey = isset($privateKey) ? bin2hex($privateKey) : '';
            $register = $userModel->register($username, $hashed, $password, $pmnemonic, $pwalletAddress, $pphantomPrivateKey, $pprivateKey);
        }
    }
}

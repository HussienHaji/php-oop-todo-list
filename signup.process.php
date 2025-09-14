<?php

require 'classes/auth.class.php';

session_start();

$auth = new Auth();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['signup'])) {

        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $passwordRepeat = $_POST['password-repeat'];

        $response = $auth->signup($username, $email, $password, $passwordRepeat);

        if ($response['status']) {
            // var_dump($_SESSION);
            header("Location: views/login.html");
            exit;
        } else {
            $_SESSION["error"] = ["page" => 'signup.html', "message" => $response['message']];
            header("Location: views/error.php");
        }
    }
}

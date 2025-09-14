<?php

require "classes/auth.class.php";

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $response = $auth->login($username, $password);

        var_dump($_SESSION);
        if ($response["status"]) {
            header("Location: index.php");
            exit;
        } else {
            $_SESSION["error"] = ["page" => 'login.html', "message" => $response['message']];
            header("Location: views/error.php");
            exit;
        }
    }
}
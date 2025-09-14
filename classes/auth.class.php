<?php
session_start();

class Auth
{

    public function signup($username, $email, $password, $passwordRepeat): array
    {
        //Check for empty fields
        if (empty(trim($username)) || empty(trim($email)) || empty(trim($password)) || empty(trim($passwordRepeat))) return ["status" => false, "message" => "All fields are required."];
        //Check for valid email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))  return ["status" => false, "message" => "Invalid email format."];
        //Check form valid password
        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) return ["status" => false, "message" => "Invalid password."];
        //Check for password and password repeat are match
        if ($password !== $passwordRepeat) return ['status' => false, "message" => "Passwords do not match."];
        //Check if the user is already exist
        if (isset($_SESSION['users'][$username])) return ['status' => false, 'message' => "Username is already taken."];
        //Check if the email is already exist
        foreach ($_SESSION['users'] as $user) {
            if ($user['email'] === $email) {
                return ['status' => false, 'message' => "Email is already taken."];
            }
        }

        $_SESSION['users'][$username] = [
            "username" => $username,
            "email" => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            "todos" => []
        ];

        return ["status" => true, "message" => "Your are successfully singed up"];
    }

    public function login($username, $password)
    {
        // Check for empty fields
        if (empty(trim($username)) || empty(trim($password))) return ['status' => false, "message" => "All fields are required."];
        //Check if the user is not exist
        if (!isset($_SESSION['users'][$username])) return ["status" => false, "message" => "user not found."];
        //Check the password
        if (!password_verify($password, $_SESSION["users"][$username]["password"])) return ['status' => false, 'message' => 'Invalid password.'];

        $_SESSION['logged-in-user'] =  $username;

        return ['status' => true, 'message' => "Login is successful."];
    }

    public function logout()
    {
        unset($_SESSION['logged-in-user']);
        session_destroy();
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['logged-in-user']);
    }
}
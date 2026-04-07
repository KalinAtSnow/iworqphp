<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];

    if ($username ===""){
        echo json_encode([
            "status" => "error",
            "message"=> "username field cannot be empty"
        ]);
    }
    if (!empty($username)) {
        // would get user info here
        $sql = "SELECT * FROM users WHERE username = '$username'";
        
        
        if (isset($_COOKIE["username"])) {
            echo json_encode([
                "status" => "success",
                "Message" => "You are logged in.",
                "username" => $username,
            ]);
        }
        else {
            echo json_encode([
                "status" => "error",
                "message" => "You do not have an account."
            ]);
        }
    }
}

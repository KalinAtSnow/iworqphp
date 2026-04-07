<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $username = $_GET["username"];

    if (!empty($username)) {
        // would get user info here
        $sql = "SELECT * FROM sales WHERE username = '$username'";
        
        if (isset($_COOKIE["username"])) {
            echo json_encode([
                "status" => "success",
                "Message" => "Your cards are...",
            ]);
        }
        else {
            echo json_encode([
                "status" => "error",
                "message" => "You do not have an account."
            ]);
        }
    }
    else {
        echo json_encode([
            "status" => "error",
            "message" => "Please input a username"
        ]);
    }
}
else {
    echo json_encode([
        "status" => "error",
        "message" => "only GET method is accepted"
    ]);  
}
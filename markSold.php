<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $pokemon = $_POST["pokemon"];
    $set = $_POST["set"];
    $quantity = $_POST["quantity"];

    if ($quantity < 1) {
        echo json_encode([
            "status" => "error",
            "message" => "You cannot sell less than 0 cards."
        ]);
        return;
    }

    if (!empty($username) && !empty($pokemon)) {

        $sql = "UPDATE pokemon SET quantity = quantity - 1 WHERE username = '$username' AND pokemon = '$pokemon' AND set = '$set'";

        if (isset($_COOKIE["username"])) {
            echo json_encode([
                "status" => "success",
                "Message" => "Your card has been marked as sold.",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Could not mark card as sold."
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Did not receive all required parameters (username, pokemon)."
        ]);
    }
}
else{ 
    echo json_encode([
        "status" => "error",
        "message" => "only POST method is allowed"
    ]);
}

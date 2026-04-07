<?php
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $pokemon = $_POST["pokemon"];
    $gimmick = $_POST["gimmick"];
    $set = $_POST["set"];
    $quantity = $_POST["quantity"];
    $price = $_POST["price"];

    if (!empty($username) ) {
        echo json_encode([
            "username" =>  $username,
            "pokemon" => $pokemon,
            "gimmick" => $gimmick,
            "set" => $set,
            "quantity" => $quantity,
            "price" => $price,
            "status" => "success"
        ]);

        setcookie("username", $username, time() + (6000), "/");

        // where the connection would go if I were using a database
        $sql = "INSERT INTO pokemon (username, pokemon, gimmick, set, quantity, price)
            VALUES ('$username', '$pokemon', '$gimmick', '$set', '$quantity', '$price')";
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Username is required"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Must be POST request"
    ]);
}

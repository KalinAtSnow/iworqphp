<!DOCTYPE html>

<head>
    <title>Inventory Stats</title>
</head>

<body>
    <?php

    $jQuery = "https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js";

    ?>
    <script src="<?php echo $jQuery; ?>"></script>
    
    <style>
        #login {
            max-width: 400px;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        
        .form-group {
            display: grid;
            grid-template-columns: 120px 1fr;
            align-items: center;
            margin-bottom: 10px;
        }

        label {
            font-weight: bold;
        }
        
        input,
        select {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
        }
        
        button {
            margin-top: 10px;
            padding: 8px;
            width: 100%;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        
        button:hover {
            background-color: #45a049;
        }
        
        .card {
            width: 200px;
            margin: 10px;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        
        .card-title {
            font-weight: bold;
            font-size: 16px;
            margin: 0 0 6px 0;
        }
        
        .card-info {
            font-size: 13px;
            color: #333;
            margin: 0;
        }
    </style>
    <script>
        let onLoad = function(username) {
            let html = "please log in";

            $("#stats").html(html);
        }

        let getStats = function(username) {
            console.log(username);
            $.ajax({
                url: "getStats.php",
                type: "GET",
                dataType: "json",
                data: {username: username},
                success: function(response) {
                    if (response.status === "error") {
                        alert("Error: " + response.message);
                    } else {
                        let html = "";

                        let user = JSON.parse(localStorage.getItem(username));

                        let totalRevenue = user.TotalRevenue;
                        let inventoryTotal = 0;
                        let totalCards = 0;

                        for (let i = 0; i < user.cards.length; i++) {
                            let card = user.cards[i];
                            totalCards += Number(card.quantity);
                            inventoryTotal += Number(card.quantity) * Number(card.price);
                        }

                        html += `
                            <div class="card">
                                <p class="card-title">
                                    Total Revenue
                                </p>
                                <p class="card-info">
                                    $${totalRevenue.toFixed(2)}
                                </p>
                                <br>
                                <p class="card-info">
                                    Cards Left to Sell: ${totalCards} 
                                </p>
                                <p class="card-info">
                                    Inventory Total: $${inventoryTotal.toFixed(2)}
                                </p>

                            </div>`;

                        $("#stats").html(html);
                    }
                }
            });
        }

        $(document).ready(function() {
            onLoad()
        });

        $(document).ready(function() {
            $("#login").submit(function(e) {
                e.preventDefault();

                let formData = $(this).serialize();

                $.ajax({
                    url: "login.php",
                    type: "POST",
                    dataType: "json",
                    data: formData,
                    success: function(response) {
                        if (response.status === "error") {
                            alert("Error: " + response.message);
                        } else {
                            getStats(response.username);
                        }
                    }
                });
            });
        });
    </script>

    <div>
        <a href="index.php" style="font-size: 20px;">Home</a>
        <a href="storage.php" style="font-size: 20px;">Store</a>
    </div>

    <form id="login">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username">
        </div>
        <button type="submit">Log In</button>
    </form>

    <div id="stats" style="display: flex; justify-content: center; margin-top: 20px;"></div>
</body>
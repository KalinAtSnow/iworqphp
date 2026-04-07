
<!DOCTYPE html>

<head>
    <title>Inventory</title>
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
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .card-title {
            font-weight: bold;
            font-size: 16px;
            margin: 0 0 6px 0;
        }
        
        .card-set {
            color: #666;
            font-size: 14px;
            margin: 0 0 8px 0;
        }
        
        .card-info {
            font-size: 13px;
            color: #333;
            margin: 0;
        }
    </style>


    <script>
        $(document).on("click", ".sell-btn", function() {
            const username = $(this).data("username");
            const pokemon = $(this).data("pokemon");
            const set = $(this).data("set");
            const quantity = $(this).data("quantity");
            
            sellOne(username, pokemon, set, quantity);
        });

        let sellOne = function(username, pokemon, set, quantity) {
            $.ajax({
                url: "markSold.php",
                type: "POST",
                dataType: "json",
                data: {
                    username: username,
                    pokemon: pokemon,
                    set: set,
                    quantity: quantity
                },
                success: function(response) {
                    if (response.status === "error") {
                        alert("Error: " + response.message);
                    } else {
                        let user = JSON.parse(localStorage.getItem(username));
                        
                        for (let i = 0; i < user.cards.length; i++) {
                            let card = user.cards[i];
                            if (card.pokemon === pokemon && card.set === set && card.quantity > 0) {
                                card.quantity = card.quantity - 1;
                                user.TotalRevenue = Number(user.TotalRevenue) + Number(card.price);
                            }
                        }
                        localStorage.setItem(username, JSON.stringify(user));
                        getCards(username);
                    }
                }
            });
        }
        
        let getCards = function(username) {
            let html = "";
            if (username == null || username == "" || username == undefined) {
                html = "please log in";
                $("#cards").html(html);
                return;
            }

            let userInfo = JSON.parse(localStorage.getItem(username));
            
            let data = JSON.parse(localStorage.getItem(username));

            if (!data || !data.cards || data.cards.length === 0) {
                $("#cards").html("You have no cards");
                return;
            }

            let cards = data.cards;
            
            for (let i = 0; i < cards.length; i++) {
                let card = cards[i];
                html += `
                    <div class="card">
                        <p class="card-title">
                        ${card.gimmick} ${card.pokemon}
                        </p>
                        <p class="card-set">
                        ${card.set}
                        </p>
                        <p class="card-info">
                        qty: ${card.quantity || "0"} 
                        • $${card.price || "0"}
                        </p>
                        <button type="button" class="btn btn-primary sell-btn"
                        data-username="${username}"
                        data-pokemon="${card.pokemon}"
                        data-set="${card.set}"
                        data-quantity="${card.quantity}">
                        Sell One
                        </button>
                        </div>`;
                    }
                    
                    $("#cards").html(html);
                }

        $(document).ready(function() {
            getCards()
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
                            getCards(response.username);
                        }
                    }
                });
            });
        });
        </script>

    <div>
        <a href="index.php" style="font-size: 20px;">Home</a>
        <a href="inventoryStats.php" style="font-size: 20px;">Inventory Stats</a>
    </div>
    <h1 style="text-align: center; font-size: 30px;">Store</h1>
        <form id="login">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username">
            </div>
            <button type="submit">Log In</button>
        </form>
        
    <div id="cards" style="display: flex; flex-wrap: wrap; justify-content: center;"></div>
</body>
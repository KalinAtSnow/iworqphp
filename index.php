<!-- ideas for the future
    css preprocessor/seperate css files
    split out scripts for cleanliness
    combine same listings
    add items in store
    sell multiple

    average price in inventory
     
    invoice/sale tracking/history
    market pricings
-->
<!DOCTYPE html>

<body>
    <?php

    $jQuery = "https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js";

    ?>
    <script src="<?php echo $jQuery; ?>"></script>
    <style>
        #myForm {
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
    </style>

    <script>
        $.ajax({
            url: "https://pokeapi.co/api/v2/pokemon?limit=50",
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.status == "error") {
                    alert("Error: " + response.message);
                } else {
                    for (let i = 0; i < response.results.length; i++) {
                        let pokemon = response.results[i];
                        $("select[name='pokemon']").append("<option value='" + pokemon.name + "'>" + pokemon.name + "</option>");
                    }
                }
            }
        });
        $(document).ready(function() {
            $("#myForm").submit(function(e) {
                e.preventDefault();

                let formData = $(this).serialize();

                $.ajax({
                    url: "saveCard.php",
                    type: "POST",
                    dataType: "json",
                    data: formData,
                    success: function(response) {
                        if (response.status == "error") {
                            alert("Error: " + response.message);
                        } else {
                            let user = JSON.parse(localStorage.getItem(response.username));

                            let card = {
                                gimmick: response.gimmick,
                                pokemon: response.pokemon,
                                set: response.set,
                                quantity: response.quantity,
                                price: response.price
                            };

                            if (user == null) {
                                user = {
                                    username: response.username,
                                    cards: [],
                                    TotalRevenue: 0
                                };
                            }

                            user.cards.push(card);

                            localStorage.setItem(response.username, JSON.stringify(user));
                            $("#response").html("Your Card " + response.pokemon + " from " + response.set + " set has been saved. You now have " + user.cards.length + " card types in your inventory.");
                        }
                    },
                });
            });
        });
    </script>

    <div>
        <a href="storage.php" style="font-size: 20px;">Store</a>
        <a href="inventoryStats.php" style="font-size: 20px;">Inventory Stats</a>
    </div>

    <div style="text-align: center; font-size: 30px;">
        Pokemon Asset Tracker
    </div>

    <form id="myForm">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username">
        </div>

        <div class="form-group">
            <label for="gimmick">Gimmick</label>
            <select name="gimmick">
                <option value="V">V</option>
                <option value="VStar">VStar</option>
                <option value="EX">EX</option>
                <option value="GX">GX</option>
                <option value="ex">ex</option>
                <option value="radiant">radiant</option>
            </select>
        </div>

        <div class="form-group">
            <label for="pokemon">Pokemon</label>
            <select name="pokemon"></select>
        </div>

        <div class="form-group">
            <label for="set">Set</label>
            <select name="set">
                <option value="base">Base</option>
                <option value="jungle">Jungle</option>
                <option value="fossil">Fossil</option>
                <option value="base2">Base 2</option>
            </select>
        </div>

        <div class="form-group">
            <label for="quantity" >Quantity</label>
            <input type="number" min="0" name="quantity">
        </div>

        <div class="form-group">
            <label for="price">Price ($)</label>
            <input type="number" min ="0" name="price">
        </div>

        <button type="submit">Submit</button>
    </form>

    <p id="response" style="text-align: center;"></p>

</body>

</html>
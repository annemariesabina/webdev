<!DOCTYPE html>
<html>
    <head>
        <title>Assignment 07</title>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

            body {
                font-family: 'Pacifico', cursive;
                background-color: #fff0f5;
                color: #c71585;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 40px;
            }

            h1 {
                font-size: 2.5em;
                margin-bottom: 30px;
            }

            h2 {
                margin-top: 15px;
                font-size: 2em;
                color: #8b008b;
            }

            .error {
                background-color: red;
                color: white;
                padding: 10px;
                width: 100%;
                max-width: 500px;
                margin-bottom: 20px;
                border-radius: 10px;
            }

            form {
                background-color: #fcfcfc;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                max-width: 600px;
                width: 100%;
            }

            form div {
                margin-bottom: 20px;
                font-size: 1.2em;
            }

            select {
                font-family: 'Pacifico', cursive;
                padding: 8px;
                border-radius: 8px;
                border: 1px solid #ccc;
                width: 100%;
                max-width: 300px;
                margin-top: 8px;
            }

            input[type="submit"] {
                padding: 10px 20px;
                font-family: 'Pacifico', cursive;
                background-color: pink;
                border: none;
                border-radius: 10px;
                color: white;
                font-size: 1em;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            input[type="submit"]:hover {
                background-color: #c71585;
            }

            img {
                margin-top: 20px;
                max-width: 300px;
                border-radius: 15px;
            }

            .results {
                display: inline-block;
                font-family: 'Pacifico', cursive;
                margin-top: 30px;
                padding: 10px 20px;
                background-color: pink;
                color: white;
                border: none;
                border-radius: 10px;
                text-decoration: none;
                font-size: 1em;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .results:hover {
                background-color: #c71585;
            }
        </style>
    </head>
    <body>
        <h1>What Kind of Flower Are You?</h1>

        <?php
            $error = $_GET['error'] ?? "";
            if ($error) {
        ?>
        <div class="error">Fill out the form!</div>

        <?php
            }
        ?>

        <?php
            $character = $_GET['character'] ?? $_COOKIE['flower_result'] ?? "";
            $filename = "";
            $flowerName = "";

            if ($character == 'hibiscus') {
                $filename = 'hibiscus.png';
                $flowerName = 'Hibiscus';
            }
            else if ($character == 'rose') {
                $filename = 'rose.png';
                $flowerName = 'Rose';
            }
            else if ($character == 'orchid') {
                $filename = 'orchid.png';
                $flowerName = 'Orchid';
            }
            else if ($character == 'lily') {
                $filename = 'lily.png';
                $flowerName = 'Lily';
            }

            if ($filename) {
                print "<img src=images/$filename>";
                print "<h2>You are a $flowerName!</h2>";
            }
        ?>

        <?php
        if ($character) {
            echo '<form action="takeagain.php" method="POST">';
            echo '<button type="submit" class="results">Take Quiz Again</button>';
            echo '</form>';
        }
        ?>

        <?php
        if (!$character) {
        ?>
        <form action="process.php" method="GET">
            <div>
                Ideal Weekend Plan:
                <select id="weekend" name="weekend">
                    <option value="empty">Select an option</option>
                    <option value="rose">Dressing up and going out in the city.</option>
                    <option value="lily">Going on a peaceful walk or to the gardens.</option>
                    <option value="orchid">Taking a class or exploring a hobby.</option>
                    <option value="hibiscus">Lounging at the beach with a fruity drink.</option>
                </select>
            </div>
            <div>
                Word that best describes your vibe:
                <select id="vibe" name="vibe">
                    <option value="empty">Select an option</option>
                    <option value="orchid">Mysterious</option>
                    <option value="hibiscus">Radiant</option>
                    <option value="lily">Graceful</option>
                    <option value="rose">Passionate</option>
                </select>
            </div>
            <div>
                Color Palette that speaks to you:
                <select id="color" name="color">
                    <option value="empty">Select an option</option>
                    <option value="rose">Deep reds and burgundy.</option>
                    <option value="lily">Soft whites, greens, and neutrals.</option>
                    <option value="orchid">Cool blues and purples.</option>
                    <option value="hibiscus">Bright pinks and corals.</option>
                </select>
            </div>
            <div>
                Love language:
                <select id="love" name="love">
                    <option value="empty">Select an option</option>
                    <option value="orchid">Gift giving or acts of service.</option>
                    <option value="hibiscus">Quality time.</option>
                    <option value="lily">Words of affirmation.</option>
                    <option value="rose">Physical touch.</option>
                </select>
            </div>
            <input type="submit">
        </form>

            <a class="results" href="results.php">View All Results</a>
            
        <?php
            }
        ?>
    </body>
</html>

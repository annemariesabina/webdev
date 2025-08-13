<!DOCTYPE html>
<html>
<head>
    <title>Flower Quiz Results</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

        body {
            font-family: 'Pacifico', cursive;
            background-color: #fcfcfc;
            color: #8b008b;
            text-align: center;
            padding: 50px;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.2em;
            margin-bottom: 40px;
        }

        .bar-container {
            width: 80%;
            max-width: 600px;
            margin: 0 auto 20px auto;
            background-color: #eee;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .bar {
            height: 40px;
            line-height: 40px;
            color: white;
            text-align: left;
            padding-left: 15px;
        }

        .rose {
            background-color: #ff6f91;
            width: 40%;
        }

        .lily {
            background-color: #b5ead7;
            width: 30%;
        }

        .orchid {
            background-color: #cbaacb;
            width: 20%;
        }

        .hibiscus {
            background-color: #ffdac1;
            width: 10%;
            color: #8b008b; 
        }

        .back-button {
            display: inline-block;
            margin-top: 40px;
            padding: 10px 20px;
            background-color: pink;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #c71585;
        }
    </style>
</head>
<body>
    <?php
    $results = file("results.txt", FILE_IGNORE_NEW_LINES);
    $counts = [
        "rose" => 0,
        "lily" => 0,
        "orchid" => 0,
        "hibiscus" => 0
    ];

    foreach ($results as $result) {
        if (isset($counts[$result])) {
            $counts[$result]++;
        }
    }

    $total = array_sum($counts);
    function percent($count, $total) {
        return $total > 0 ? round(($count / $total) * 100) : 0;
    }
    ?>

    <h1>Flower Quiz Results</h1>
    <p>In total there have been <?php echo $total; ?> quiz submissions.</p>

    <div class="bar-container">
        <div class="bar rose" style="width: <?= percent($counts['rose'], $total); ?>%;">
            Rose <?= percent($counts['rose'], $total); ?>%
        </div>
    </div>

    <div class="bar-container">
        <div class="bar lily" style="width: <?= percent($counts['lily'], $total); ?>%;">
            Lily <?= percent($counts['lily'], $total); ?>%
        </div>
    </div>

    <div class="bar-container">
        <div class="bar orchid" style="width: <?= percent($counts['orchid'], $total); ?>%;">
            Orchid <?= percent($counts['orchid'], $total); ?>%
        </div>
    </div>

    <div class="bar-container">
        <div class="bar hibiscus" style="width: <?= percent($counts['hibiscus'], $total); ?>%;">
            Hibiscus <?= percent($counts['hibiscus'], $total); ?>%
        </div>
    </div>

    <a class="back-button" href="index.php">Back to Quiz</a>
</body>
</html>

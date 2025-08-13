<?php
    $weekend = $_GET['weekend'];
    $vibe = $_GET['vibe'];
    $color = $_GET['color'];
    $love = $_GET['love'];

    if ($weekend == 'empty' || $vibe == 'empty' || $color == 'empty' || $love == 'empty') {
        header("Location: index.php?error=missingstuff");
        exit();
    }

    $rose = 0;
    $lily = 0;
    $orchid = 0;
    $hibiscus = 0;

    if ($weekend == 'rose') {
        $rose++;
    }
    else if ($weekend == 'lily') {
        $lily++;
    }
    else if ($weekend == 'orchid') {
        $orchid++;
    }
    else if ($weekend == 'hibiscus') {
        $hibiscus++;
    }
    else {
        header("Location: index.php?error=invalidcharacter");
        exit();
    }

    if ($vibe == 'rose') {
        $rose++;
    }
    else if ($vibe == 'lily') {
        $lily++;
    }
    else if ($vibe == 'orchid') {
        $orchid++;
    }
    else if ($vibe == 'hibiscus') {
        $hibiscus++;
    }
    else {
        header("Location: index.php?error=invalidcharacter");
        exit();
    }

    if ($color == 'rose') {
        $rose++;
    }
    else if ($color == 'lily') {
        $lily++;
    }
    else if ($color == 'orchid') {
        $orchid++;
    }
    else if ($color == 'hibiscus') {
        $hibiscus++;
    }
    else {
        header("Location: index.php?error=invalidcharacter");
        exit();
    }

    if ($love == 'rose') {
        $rose++;
    }
    else if ($love == 'lily') {
        $lily++;
    }
    else if ($love == 'orchid') {
        $orchid++;
    }
    else if ($love == 'hibiscus') {
        $hibiscus++;
    }
    else {
        header("Location: index.php?error=invalidcharacter");
        exit();
    }

    $finalResult = "";

    if ($rose >= $lily && $rose >= $orchid && $rose >= $hibiscus) {
        $finalResult = "rose";
    }
    else if ($lily >= $rose && $lily >= $orchid && $lily >= $hibiscus) {
        $finalResult = "lily";
    }
    else if ($orchid >= $rose && $orchid >= $lily && $orchid >= $hibiscus) {
        $finalResult = "orchid";
    }
    else {
        $finalResult = "hibiscus";
    }

    file_put_contents("results.txt", $finalResult . "\n", FILE_APPEND);
    setcookie("flower_result", $finalResult, time() + 86400, "/");
    header("Location: index.php?character=$finalResult");
    exit(); 
?>

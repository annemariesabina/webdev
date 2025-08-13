<!DOCTYPE html>
<html>
<head>
  <title>Add Movie</title>
</head>
<body>

<?php include 'layout.php'; ?>

<!-- form for user to search -->
<form method="get">
    <label>Title:</label>
    <input type="text" name="title">
    <br><br>
    <label>Year:</label>
    <input type="text" name="year">
    <button type="submit">Search</button>
</form>

<?php
$rawTitle = $_GET['title'] ?? '';
$normalizedTitle = preg_replace("/[^\w\s]/u", "", $rawTitle);

if (!empty($_GET['title']) || !empty($_GET['year'])) {
    // for i6 access to database
    $db = new SQlite3('/home/asp9128/databases/movies.db');

    // for local access to database
    //$db = new SQlite3('databases/movies.db');

    $conditions = [];
    $params = [];

    // for special characters 
    if (!empty($rawTitle)) {
        $conditions[] = "REPLACE(REPLACE(REPLACE(title, '!', ''), '?', ''), '-', '') LIKE :title";
        $params[':title'] = "%" . $normalizedTitle . "%";
    }

    if (!empty($_GET['year'])) {
        $conditions[] = "year = :year";
        $params[':year'] = $_GET['year'];
    }

    $where = implode(" AND ", $conditions);
    $stmt = $db->prepare("SELECT * FROM movies WHERE $where");

    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_numeric($val) ? SQLITE3_INTEGER : SQLITE3_TEXT);
    }

    $result = $stmt->execute();

    echo "<ul>";
    $found = false;
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        echo "<li>" . htmlspecialchars($row['title']) . " (" . htmlspecialchars($row['year']) . ")</li>";
        $found = true;
    }

    if (!$found) {
        echo "<li>No matching movies found.</li>";
    }
    echo "</ul>";

    $db->close();
}
?>
</body>
</html>

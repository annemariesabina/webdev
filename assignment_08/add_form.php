<!DOCTYPE html>
<html>
<head>
  <title>Add Movie</title>
</head>
<body>

<?php include 'layout.php'; ?>

<?php
// for i6 access to database
$db = new SQlite3('/home/asp9128/databases/movies.db');

// for local access to database
//$db = new SQlite3('databases/movies.db');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $year = $_POST['year'];

    if (!empty($title) && !empty($year)) {
        $stmt = $db->prepare("INSERT INTO movies (title, year) VALUES (:title, :year)");
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':year', $year, SQLITE3_INTEGER);
        $stmt->execute();
        echo "<div class='success-add'>Movie was added successfully!</div>";
    } else {
        echo "<div class='error-add'>Please fill out both fields.</div>";
    }
}
$db->close();
?>

<!-- form for user to fill out -->
<form method="POST">
    <label>Title:</label>
    <input type="text" name="title">
    <br><br>
    <label>Year:</label>
    <input type="number" name="year">
    <br><br>
    <button type="submit">Save</button>
</form>

</body>
</html>

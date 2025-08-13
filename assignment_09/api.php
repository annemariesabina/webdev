<?php
// Command from either GET or POST
$command = $_GET['command'] ?? $_POST['command'] ?? null;

if (!$command) {
    print "error1";
    exit();
}
error_log("Command received: $command");

// Connect to SQLite database (locally on my computer)
// $db = new SQLite3(__DIR__ . '/databases/chat.db');

// Connect to SQLite database in i6 (outside public_html)
$db = new SQlite3('/home/asp9128/databases/chat.db');

// Adding database tables
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL
);");

$db->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    message TEXT NOT NULL,
    date TEXT NOT NULL
);");

// LOGIN OR REGISTER
if ($command === 'login_or_register') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    error_log("Username: $username | Password: $password");

    if (!$username || !$password) {
        echo json_encode(["status" => "error", "message" => "Missing credentials"]);
        exit();
    }

    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindValue(":username", $username);
    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if ($result) {
        if ($result['password'] === $password) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Incorrect password"]);
        }
    } else {
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
        $stmt->bindValue(":username", $username);
        $stmt->bindValue(":password", $password);
        $stmt->execute();
        echo json_encode(["status" => "success", "message" => "User registered"]);
    }
    exit();
}

// CLEAR MESSAGES
if ($command === 'clear_messages') {
    $db->exec("DELETE FROM messages");
    echo json_encode(["status" => "success", "message" => "Messages cleared"]);
    exit();
}

// GET MESSAGES
if ($command === 'get_messages') {
    $sql = "SELECT id, message, username, date FROM messages ORDER BY date";
    $statement = $db->prepare($sql);
    $result = $statement->execute();

    $send_back = [];
    while ($row = $result->fetchArray()) {
        $record = [
            'id' => $row['id'],
            'message' => $row['message'],
            'username' => $row['username'],
            'date' => $row['date']
        ];
        array_push($send_back, $record);
    }
    print json_encode($send_back);
    exit();
}

// SAVE MESSAGE
if ($command === 'save_message') {
    $username = $_POST['username'] ?? '';
    $message = $_POST['message'] ?? '';
    $date = date("Y-m-d H:i:s");

    $sql = "INSERT INTO messages (username, message, date) VALUES (:username, :message, :date)";
    $statement = $db->prepare($sql);
    $statement->bindValue(':username', $username);
    $statement->bindValue(':message', $message);
    $statement->bindValue(':date', $date);
    $result = $statement->execute();
    $id = $db->lastInsertRowID();

    if ($id) {
        print "success";
    } else {
        print "error2";
    }
    exit();
}
?>

<?php
if (file_exists('todo_data.txt')) {
    echo file_get_contents('todo_data.txt');
} else {
    echo json_encode([]);
}
?>

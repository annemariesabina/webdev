<?php
$data = $_POST['todoData'];
file_put_contents('todo_data.txt', $data);
?>

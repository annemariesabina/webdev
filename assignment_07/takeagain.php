<?php
setcookie("flower_result", "", time() - 3600, "/");
header("Location: index.php");
exit();
?>

<?php
session_start();

$_SESSION = array();
if (session_id() != "") {
    setcookie(session_name(), '', time() - 2592000, '/');
}
session_destroy();

header('Location: login.php?logout=1');
exit();
?>

<?php
session_start();
if(isset($_COOKIE['dark_mode'])) {
    setcookie('dark_mode', '', time() - 3600, '/');
} else {
    setcookie('dark_mode', '1', time() + (86400 * 365), '/');
}
header("Location: " . $_SERVER['HTTP_REFERER']);
?>
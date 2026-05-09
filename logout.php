<?php
// Logout - destroys session and redirects
require_once 'config.php';

$_SESSION = [];
session_destroy();
redirect('login.php');
?>

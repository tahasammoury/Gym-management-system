<?php
session_start();
unset($_SESSION['username']);
unset($_SESSION['user_id']);
session_destroy();

require_once "../config/config.php";
header("location: ".APPURL."");
exit;
?>

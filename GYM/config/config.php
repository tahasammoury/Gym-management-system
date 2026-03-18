<?php
$dsn  = "sqlsrv:Server=localhost;Database=GymDB;Encrypt=yes;TrustServerCertificate=yes";
$user = "GymStaffLogin";
$pass = "Staff@12345";

try {
    $conn = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}


if(!defined('APPURL')) define('APPURL','http://localhost/GYM');
if(!defined('ADMINURL')) define('ADMINURL', 'http://localhost/GYM/admin-panel');
if(!defined('IMGURL')) define('IMGURL', APPURL . "/images");
?>

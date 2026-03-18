<?php
session_start();
require_once "../config/config.php";

if(!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("location: ../users/dashboard.php");
    exit;
}

$session_id = $_GET['id'];
$member_id = $_SESSION['user_id'];

try {
    // Check if the booking exists for this user
    $check = $conn->prepare("SELECT SESSIONID FROM BOOKING WHERE SESSIONID = :sid AND MEMBERID = :mid");
    $check->execute([':sid' => $session_id, ':mid' => $member_id]);
    
    if($check->fetch()) {
        $delete = $conn->prepare("DELETE FROM BOOKING WHERE SESSIONID = :sid AND MEMBERID = :mid");
        $delete->execute([':sid' => $session_id, ':mid' => $member_id]);
        
        header("location: ../users/dashboard.php?success=Your booking has been cancelled.");
        exit;
    } else {
        header("location: ../users/dashboard.php?error=Booking not found or already cancelled.");
        exit;
    }
} catch (PDOException $e) {
    header("location: ../users/dashboard.php?error=Database Error: " . $e->getMessage());
    exit;
}
?>

<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_GET['sid']) && isset($_GET['mid'])) {
    $sid = $_GET['sid'];
    $mid = $_GET['mid'];
    
    try {
        $delete = $conn->prepare("EXEC sp_AppDeleteBooking @SID = :sid, @MID = :mid");
        $delete->execute([':sid' => $sid, ':mid' => $mid]);
        
        header("location: show-bookings.php");
    } catch (PDOException $e) {
        echo "<script>alert('Error deleting booking: " . addslashes($e->getMessage()) . "'); window.location.href='show-bookings.php';</script>";
    }
} else {
    header("location: show-bookings.php");
}
?>

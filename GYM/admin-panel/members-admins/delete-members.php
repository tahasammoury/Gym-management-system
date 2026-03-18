<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $delete = $conn->prepare("EXEC sp_AppDeleteMember @ID = :id");
        $delete->execute([':id' => $id]);
        header("location: show-members.php");
    } catch (Exception $e) {
        echo "<script>alert('Error: Could not delete member. Details: " . addslashes($e->getMessage()) . "'); window.location.href='show-members.php';</script>";
    }
}
?>

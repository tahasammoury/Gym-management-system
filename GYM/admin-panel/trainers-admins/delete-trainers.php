<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $delete = $conn->prepare("EXEC sp_AppDeleteTrainer @ID = :id");
        $delete->execute([':id' => $id]);
        header("location: show-trainers.php");
    } catch (Exception $e) {
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.location.href='show-trainers.php';</script>";
    }
}
?>

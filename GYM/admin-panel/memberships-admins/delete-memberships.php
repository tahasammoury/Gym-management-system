<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $conn->beginTransaction();

        // 1. Delete Subscriptions using this type
        $delSubs = $conn->prepare("DELETE FROM SUBSCRIPTION WHERE TYPEID = :id");
        $delSubs->execute([':id' => $id]);

        // 2. Delete Membership Type
        $delete = $conn->prepare("DELETE FROM MEMBERSHIPTYPE WHERE TYPEID = :id");
        $delete->execute([':id' => $id]);

        $conn->commit();
        header("location: show-memberships.php");
    } catch (Exception $e) {
        $conn->rollBack();
        echo "<script>alert('Error: Could not delete membership plan. Details: " . addslashes($e->getMessage()) . "'); window.location.href='show-memberships.php';</script>";
    }
}
?>

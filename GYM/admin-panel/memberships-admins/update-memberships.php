<?php require "../layouts/header.php" ; ?> 

<?php 
if(!isset($_GET['id'])) {
    header("location: show-memberships.php");
}

$id = $_GET['id'];

// Fetch existing plan data
$qPlan = $conn->prepare("SELECT * FROM MEMBERSHIPTYPE WHERE TYPEID = :id");
$qPlan->execute([':id' => $id]);
$planData = $qPlan->fetch(PDO::FETCH_OBJ);

if(isset($_POST['submit'])) {
    if(empty($_POST['typename']) OR empty($_POST['price'])) {
        echo "<script>alert('Please fill name and price');</script>";
    } else {
        $typename = $_POST['typename'];
        $durationdays = $_POST['durationdays'];
        $price = $_POST['price'];
        
        $image = $_FILES['image']['name'];
        if($image) {
            $dir = "../../images/memberships/" . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $dir);
        } else {
            $image = $planData->IMAGE;
        }

        $update = $conn->prepare("UPDATE MEMBERSHIPTYPE SET TYPENAME = :name, DURATIONDAYS = :days, PRICE = :price, IMAGE = :img WHERE TYPEID = :id");
        $update->execute([
            ":name" => $typename,
            ":days" => $durationdays,
            ":price" => $price,
            ":img" => $image,
            ":id" => $id
        ]);

        header("location: show-memberships.php");
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Update Membership Plan</h2>
        <form method="POST" action="update-memberships.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label>Plan Name</label>
                <input type="text" name="typename" class="form-control" value="<?php echo $planData->TYPENAME; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Duration (in Days)</label>
                <input type="number" name="durationdays" class="form-control" value="<?php echo $planData->DURATIONDAYS; ?>" required>
            </div>

            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $planData->PRICE; ?>" required>
            </div>

            <div class="form-group">
                <label>Plan Image (Leave blank to keep current)</label>
                <input type="file" name="image" class="form-control">
                <?php if($planData->IMAGE): ?>
                    <img src="<?php echo IMGURL; ?>/memberships/<?php echo $planData->IMAGE; ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Update Plan</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

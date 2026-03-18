<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_POST['submit'])) {
    if(empty($_POST['typename']) OR empty($_POST['durationdays']) OR empty($_POST['price'])) {
        echo "<script>alert('Please fill all fields');</script>";
    } else {
        $typename = $_POST['typename'];
        $durationdays = $_POST['durationdays'];
        $price = $_POST['price'];
        $image = $_FILES['image']['name'];
        
        $dir = "../../images/memberships/" . basename($image);

        try {
            // Enable identity insert toggle just as a safeguard
            try { $conn->exec("SET IDENTITY_INSERT MEMBERSHIPTYPE ON"); } catch (Exception $e) {}

            $insert = $conn->prepare("INSERT INTO MEMBERSHIPTYPE (TYPENAME, DURATIONDAYS, PRICE, IMAGE) 
                                      VALUES (:name, :days, :price, :img)");
            
            $insert->execute([
                ":name" => $typename,
                ":days" => $durationdays,
                ":price" => $price,
                ":img" => $image
            ]);

            try { $conn->exec("SET IDENTITY_INSERT MEMBERSHIPTYPE OFF"); } catch (Exception $e) {}

            if(!empty($image)) {
                move_uploaded_file($_FILES['image']['tmp_name'], $dir);
            }
            
            header("location: show-memberships.php");
        } catch (PDOException $e) {
            $error_msg = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Add New Membership Plan</h2>
        
        <?php if(isset($error_msg)): ?>
            <div class="alert alert-danger" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add-memberships.php" enctype="multipart/form-data">
            <div class="form-group">
                <label>Plan Name</label>
                <input type="text" name="typename" class="form-control" placeholder="e.g. Platinum Gladiator" required>
            </div>
            
            <div class="form-group">
                <label>Duration (in Days)</label>
                <input type="number" name="durationdays" class="form-control" placeholder="30" required>
            </div>

            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="99.99" required>
            </div>

            <div class="form-group">
                <label>Plan Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Create Plan</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

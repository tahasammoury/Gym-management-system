<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_POST['submit'])) {
    if(empty($_POST['fullname']) OR empty($_POST['speciality']) OR empty($_POST['phone'])) {
        echo "<script>alert('Please fill all fields');</script>";
    } else {
        $fullname = $_POST['fullname'];
        $speciality = $_POST['speciality'];
        $phone = $_POST['phone'];
        $image = $_FILES['image']['name'];
        
        $dir = "../../images/trainers/" . basename($image);

        try {

            // Enable identity insert just in case the table has the property
            try { $conn->exec("SET IDENTITY_INSERT TRAINER ON"); } catch (Exception $e) {}

            $insert = $conn->prepare("INSERT INTO TRAINER ( FULLNAME, SPECIALITY, PHONE, IMAGE) 
                                      VALUES ( :name, :spec, :phone, :img)");
            
            $insert->execute([
                
                ":name" => $fullname,
                ":spec" => $speciality,
                ":phone" => $phone,
                ":img" => $image
            ]);

            try { $conn->exec("SET IDENTITY_INSERT TRAINER OFF"); } catch (Exception $e) {}

            if(!empty($image)) {
                move_uploaded_file($_FILES['image']['tmp_name'], $dir);
            }
            
            header("location: show-trainers.php");
        } catch (PDOException $e) {
            $error_msg = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Add New Trainer</h2>
        
        <?php if(isset($error_msg)): ?>
            <div class="alert alert-danger" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add-trainers.php" enctype="multipart/form-data">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" placeholder="John Doe" required>
            </div>
            
            <div class="form-group">
                <label>Speciality</label>
                <input type="text" name="speciality" class="form-control" placeholder="Bodybuilding / Yoga" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="+123456789" required>
            </div>

            <div class="form-group">
                <label>Trainer Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Register Trainer</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

<?php require "../layouts/header.php" ; ?> 

<?php 
if(!isset($_GET['id'])) {
    header("location: show-trainers.php");
}

$id = $_GET['id'];

// Fetch existing trainer data
$qTrainer = $conn->prepare("SELECT * FROM TRAINER WHERE TRAINERID = :id");
$qTrainer->execute([':id' => $id]);
$trainerData = $qTrainer->fetch(PDO::FETCH_OBJ);

if(isset($_POST['submit'])) {
    if(empty($_POST['fullname']) OR empty($_POST['speciality'])) {
        echo "<script>alert('Please fill name and speciality');</script>";
    } else {
        $fullname = $_POST['fullname'];
        $speciality = $_POST['speciality'];
        $phone = $_POST['phone'];
        
        $image = $_FILES['image']['name'];
        if($image) {
            $dir = "../../images/trainers/" . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $dir);
        } else {
            $image = $trainerData->IMAGE;
        }

        $update = $conn->prepare("UPDATE TRAINER SET FULLNAME = :name, SPECIALITY = :spec, PHONE = :phone, IMAGE = :img WHERE TRAINERID = :id");
        $update->execute([
            ":name" => $fullname,
            ":spec" => $speciality,
            ":phone" => $phone,
            ":img" => $image,
            ":id" => $id
        ]);

        header("location: show-trainers.php");
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Update Trainer</h2>
        <form method="POST" action="update-trainers.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" value="<?php echo $trainerData->FULLNAME; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Speciality</label>
                <input type="text" name="speciality" class="form-control" value="<?php echo $trainerData->SPECIALITY; ?>" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo $trainerData->PHONE; ?>" required>
            </div>

            <div class="form-group">
                <label>Trainer Image (Leave blank to keep current)</label>
                <input type="file" name="image" class="form-control">
                <?php if($trainerData->IMAGE): ?>
                    <img src="<?php echo IMGURL; ?>/trainers/<?php echo $trainerData->IMAGE; ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Update Trainer</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

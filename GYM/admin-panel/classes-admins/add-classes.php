<?php require "../layouts/header.php" ; ?> 

<?php 
// Fetch Trainers for the dropdown
$qTrainers = $conn->query("SELECT TRAINERID, FULLNAME FROM TRAINER");
$trainers = $qTrainers->fetchAll(PDO::FETCH_OBJ);

if(isset($_POST['submit'])) {
    if(empty($_POST['classname']) OR empty($_POST['trainer_id']) OR empty($_POST['sessiondate']) OR empty($_POST['starttime']) OR empty($_POST['endtime']) OR empty($_POST['capacity'])) {
        echo "<script>alert('Please fill all fields');</script>";
    } else {
        $classname = $_POST['classname'];
        $trainer_id = $_POST['trainer_id'];
        $sessiondate = $_POST['sessiondate'];
        $starttime = $_POST['starttime'];
        $endtime = $_POST['endtime'];
        $capacity = $_POST['capacity'];
        $image = $_FILES['image']['name'];
        
        $dir = "../../images/classes/" . basename($image);

        try {
            // Enable identity insert toggle just as a safeguard
            try { $conn->exec("SET IDENTITY_INSERT CLASS ON"); } catch (Exception $e) {}

            $insert = $conn->prepare("INSERT INTO CLASS (TRAINERID, CLASSNAME, SESSIONDATE, STARTTIME, ENDTIME, CAPACITY, IMAGE) 
                                      VALUES (:tid, :name, :date, :start, :end, :cap, :img)");
            
            $insert->execute([
                ":tid" => $trainer_id,
                ":name" => $classname,
                ":date" => $sessiondate,
                ":start" => $starttime,
                ":end" => $endtime,
                ":cap" => $capacity,
                ":img" => $image
            ]);

            try { $conn->exec("SET IDENTITY_INSERT CLASS OFF"); } catch (Exception $e) {}

            if(!empty($image)) {
                move_uploaded_file($_FILES['image']['tmp_name'], $dir);
            }
            
            header("location: show-classes.php");
        } catch (PDOException $e) {
            $error_msg = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Add New Gym Class</h2>
        
        <?php if(isset($error_msg)): ?>
            <div class="alert alert-danger" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add-classes.php" enctype="multipart/form-data">
            <div class="form-group">
                <label>Class Name</label>
                <input type="text" name="classname" class="form-control" placeholder="e.g. Morning Yoga" required>
            </div>
            
            <div class="form-group">
                <label>Trainer</label>
                <select name="trainer_id" class="form-control" required>
                    <option value="">Select Trainer</option>
                    <?php foreach($trainers as $trainer) : ?>
                        <option value="<?php echo $trainer->TRAINERID; ?>"><?php echo $trainer->FULLNAME; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row" style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Session Date</label>
                    <input type="date" name="sessiondate" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Capacity</label>
                    <input type="number" name="capacity" class="form-control" placeholder="30" required>
                </div>
            </div>

            <div class="row" style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Start Time</label>
                    <input type="time" name="starttime" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>End Time</label>
                    <input type="time" name="endtime" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>Class Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Create Class</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

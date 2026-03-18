<?php require "../layouts/header.php" ; ?> 

<?php 
if(!isset($_GET['id'])) {
    header("location: show-classes.php");
}

$id = $_GET['id'];

// Fetch the existing class data
$qClass = $conn->prepare("SELECT * FROM CLASS WHERE SESSIONID = :id");
$qClass->execute([':id' => $id]);
$classData = $qClass->fetch(PDO::FETCH_OBJ);

// Fetch Trainers for the dropdown
$qTrainers = $conn->query("SELECT TRAINERID, FULLNAME FROM TRAINER");
$trainers = $qTrainers->fetchAll(PDO::FETCH_OBJ);

if(isset($_POST['submit'])) {
    if(empty($_POST['classname']) OR empty($_POST['trainer_id']) OR empty($_POST['sessiondate'])) {
        echo "<script>alert('Please fill at least name, trainer and date');</script>";
    } else {
        $classname = $_POST['classname'];
        $trainer_id = $_POST['trainer_id'];
        $sessiondate = $_POST['sessiondate'];
        $starttime = $_POST['starttime'];
        $endtime = $_POST['endtime'];
        $capacity = $_POST['capacity'];
        
        $image = $_FILES['image']['name'];
        if($image) {
            $dir = "../../images/classes/" . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $dir);
        } else {
            $image = $classData->IMAGE; // Keep old image if not uploading new one
        }

        $update = $conn->prepare("UPDATE CLASS SET 
                                  TRAINERID = :tid, 
                                  CLASSNAME = :name, 
                                  SESSIONDATE = :date, 
                                  STARTTIME = :start, 
                                  ENDTIME = :end, 
                                  CAPACITY = :cap, 
                                  IMAGE = :img 
                                  WHERE SESSIONID = :id");
        
        $update->execute([
            ":tid" => $trainer_id,
            ":name" => $classname,
            ":date" => $sessiondate,
            ":start" => $starttime,
            ":end" => $endtime,
            ":cap" => $capacity,
            ":img" => $image,
            ":id" => $id
        ]);

        header("location: show-classes.php");
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Update Gym Class</h2>
        <form method="POST" action="update-classes.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label>Class Name</label>
                <input type="text" name="classname" class="form-control" value="<?php echo $classData->CLASSNAME; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Trainer</label>
                <select name="trainer_id" class="form-control" required>
                    <?php foreach($trainers as $trainer) : ?>
                        <option value="<?php echo $trainer->TRAINERID; ?>" <?php if($trainer->TRAINERID == $classData->TRAINERID) echo 'selected'; ?>>
                            <?php echo $trainer->FULLNAME; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row" style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Session Date</label>
                    <input type="date" name="sessiondate" class="form-control" value="<?php echo (new DateTime($classData->SESSIONDATE))->format('Y-m-d'); ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Capacity</label>
                    <input type="number" name="capacity" class="form-control" value="<?php echo $classData->CAPACITY; ?>" required>
                </div>
            </div>

            <div class="row" style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Start Time</label>
                    <input type="time" name="starttime" class="form-control" value="<?php echo (new DateTime($classData->STARTTIME))->format('H:i'); ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>End Time</label>
                    <input type="time" name="endtime" class="form-control" value="<?php echo (new DateTime($classData->ENDTIME))->format('H:i'); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Class Image (Leave blank to keep current)</label>
                <input type="file" name="image" class="form-control">
                <img src="<?php echo IMGURL; ?>/classes/<?php echo $classData->IMAGE; ?>" width="100" class="mt-2">
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Update Class</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

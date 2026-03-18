<?php require "../layouts/header.php" ; ?> 

<?php 
// Fetch all trainers
$query = "EXEC sp_AppAdminGetAllTrainers";
$stmt = $conn->query($query);
$allTrainers = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Gym Trainers</h2>
        <a href="add-trainers.php" class="btn btn-primary">Add New Trainer</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Full Name</th>
                <th>Speciality</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allTrainers as $trainer) : ?>
            <tr>
                <td><?php echo $trainer->TRAINERID; ?></td>
                <td>
                    <img src="<?php echo IMGURL; ?>/trainers/<?php echo $trainer->IMAGE ?? 'default.png'; ?>" width="50" height="50" style="border-radius: 5px; object-fit: cover;">
                </td>
                <td><?php echo $trainer->FULLNAME; ?></td>
                <td><?php echo $trainer->SPECIALITY; ?></td>
                <td><?php echo $trainer->PHONE; ?></td>
                <td>
                    <a href="trainer-assignments.php?trainer_id=<?php echo $trainer->TRAINERID; ?>" class="btn btn-dark btn-sm">Schedule</a>
                    <a href="update-trainers.php?id=<?php echo $trainer->TRAINERID; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete-trainers.php?id=<?php echo $trainer->TRAINERID; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require "../layouts/footer.php" ; ?> 

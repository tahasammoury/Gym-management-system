<?php require "../layouts/header.php" ; ?> 

<?php 
// Fetch all classes with trainer names
$query = "EXEC sp_AppAdminGetAllClasses";
$stmt = $conn->query($query);
$allClasses = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Gym Classes</h2>
        <a href="add-classes.php" class="btn btn-primary">Add New Class</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Class Name</th>
                <th>Trainer</th>
                <th>Date</th>
                <th>Time</th>
                <th>Capacity</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allClasses as $class) : ?>
            <tr>
                <td><?php echo $class->SESSIONID; ?></td>
                <td>
                    <img src="<?php echo IMGURL; ?>/classes/<?php echo $class->IMAGE; ?>" width="50" height="50" style="border-radius: 5px; object-fit: cover;">
                </td>
                <td><?php echo $class->CLASSNAME; ?></td>
                <td><?php echo $class->TRAINER_NAME ?? 'N/A'; ?></td>
                <td><?php echo (new DateTime($class->SESSIONDATE))->format('M j, Y'); ?></td>
                <td>
                    <?php 
                        $start = (new DateTime($class->STARTTIME))->format('H:i');
                        $end = (new DateTime($class->ENDTIME))->format('H:i');
                        echo $start . " - " . $end;
                    ?>
                </td>
                <td><?php echo $class->CAPACITY; ?></td>
                <td>
                    <a href="../bookings-admins/show-bookings.php?session_id=<?php echo $class->SESSIONID; ?>" class="btn btn-success btn-sm">View Bookings</a>
                    <a href="update-classes.php?id=<?php echo $class->SESSIONID; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete-classes.php?id=<?php echo $class->SESSIONID; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require "../layouts/footer.php" ; ?> 

<?php require "../layouts/header.php" ; ?> 

<?php 
$trainer_id = isset($_GET['trainer_id']) ? $_GET['trainer_id'] : null;
$trainer_name_header = "";

if ($trainer_id) {
    // 1. Fetch Trainer Details for the header
    $qTrainer = $conn->prepare("SELECT FULLNAME FROM TRAINER WHERE TRAINERID = :id");
    $qTrainer->execute([':id' => $trainer_id]);
    $trainer_res = $qTrainer->fetch(PDO::FETCH_OBJ);
    if ($trainer_res) $trainer_name_header = " for " . $trainer_res->FULLNAME;

    // 2. Fetch Classes for this specific trainer using SP
    $query = $conn->prepare("EXEC sp_AppGetTrainerSchedule @TrainerID = :tid");
    $query->execute([':tid' => $trainer_id]);
} else {
    // Fetch all trainers and their class counts
    $query = $conn->query("EXEC sp_AppAdminGetTrainerAssignments");
}
$results = $query->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row">
    <div class="col">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Trainer Assignments<?php echo $trainer_name_header; ?></h2>
                    <?php if($trainer_id): ?>
                        <a href="trainer-assignments.php" class="btn btn-outline-secondary btn-sm">View All Trainers</a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mt-2">
                        <thead class="table-light">
                            <?php if($trainer_id): ?>
                                <tr>
                                    <th>Class Image</th>
                                    <th>Class Name</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th class="text-center">Capacity</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <th>Trainer Image</th>
                                    <th>Trainer Name</th>
                                    <th>Speciality</th>
                                    <th class="text-center">Total Classes</th>
                                    <th class="text-end">Assignments</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php foreach($results as $row) : ?>
                            <tr>
                                <?php if($trainer_id): ?>
                                    <td>
                                        <img src="<?php echo IMGURL; ?>/classes/<?php echo $row->IMAGE; ?>" width="50" height="50" style="border-radius: 8px; object-fit: cover;">
                                    </td>
                                    <td class="fw-bold"><?php echo $row->CLASSNAME; ?></td>
                                    <td><?php echo (new DateTime($row->SESSIONDATE))->format('M j, Y'); ?></td>
                                    <td>
                                        <?php 
                                            echo (new DateTime($row->STARTTIME))->format('H:i') . " - " . (new DateTime($row->ENDTIME))->format('H:i');
                                        ?>
                                    </td>
                                    <td class="text-center"><?php echo $row->CAPACITY; ?></td>
                                    <td class="text-end">
                                        <a href="../bookings-admins/show-bookings.php?session_id=<?php echo $row->SESSIONID; ?>" class="btn btn-sm btn-soft-primary" style="background: #e7f1ff; color: #0d6efd;">
                                            <i class="fas fa-users"></i> Bookings
                                        </a>
                                        <a href="../classes-admins/update-classes.php?id=<?php echo $row->SESSIONID; ?>" class="btn btn-sm btn-soft-warning" style="background: #fff3cd; color: #856404;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                <?php else: ?>
                                    <td>
                                        <img src="<?php echo IMGURL; ?>/trainers/<?php echo $row->IMAGE ?? 'default.png'; ?>" width="50" height="50" style="border-radius: 8px; object-fit: cover;">
                                    </td>
                                    <td class="fw-bold"><?php echo $row->FULLNAME; ?></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $row->SPECIALITY; ?></span></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill"><?php echo $row->CLASS_COUNT; ?> Classes</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="trainer-assignments.php?trainer_id=<?php echo $row->TRAINERID; ?>" class="btn btn-sm btn-dark">
                                            <i class="fas fa-list-ul me-1"></i> View Schedule
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if(count($results) == 0) : ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted lead">No classes assigned yet.</p>
                        <a href="../classes-admins/add-classes.php" class="btn btn-primary">Assign a Class</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

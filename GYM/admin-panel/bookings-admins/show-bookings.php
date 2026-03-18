<?php require "../layouts/header.php" ; ?> 

<?php 
    $session_id = isset($_GET['session_id']) ? $_GET['session_id'] : null;
    $class_name = "";

    if ($session_id) {
        // Fetch specific class name for the title
        $qClass = $conn->prepare("EXEC sp_AppGetClassDetails @SessionID = :id");
        $qClass->execute([':id' => $session_id]);
        $class_res = $qClass->fetch(PDO::FETCH_OBJ);
        if ($class_res) $class_name = " for " . $class_res->CLASSNAME;

        $bookings = $conn->prepare("EXEC sp_AppAdminGetBookings @SessionID = :sid");
        $bookings->execute([':sid' => $session_id]);
    } else {
        $bookings = $conn->query("EXEC sp_AppAdminGetBookings");
    }
    $allBookings = $bookings->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Class Bookings<?php echo $class_name; ?></h5>
                    <?php if($session_id): ?>
                        <a href="show-bookings.php" class="btn btn-secondary btn-sm">Show All Bookings</a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Member Name</th>
                                <th scope="col">Class Name</th>
                                <th scope="col">Booking Date</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($allBookings as $index => $booking) : ?>
                            <tr>
                                <th scope="row"><?php echo $index + 1; ?></th>
                                <td><?php echo $booking->MEMBER_NAME; ?></td>
                                <td><?php echo $booking->CLASS_NAME; ?></td>
                                <td><?php echo (new DateTime($booking->BOOKINGDATE))->format('M j, Y g:i A'); ?></td>
                                <td>
                                    <span class="badge" style="background-color: #e7f1ff; color: #0d6efd; padding: 5px 10px; border-radius: 5px;">
                                        <?php echo $booking->ATTENDANCESTATUS; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="delete-bookings.php?sid=<?php echo $booking->SESSIONID; ?>&mid=<?php echo $booking->MEMBERID; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this booking?')" 
                                       class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if(count($allBookings) == 0) : ?>
                    <div class="alert alert-info text-center mt-3">
                        No bookings found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

<?php require "../includes/header.php" ; ?>

<?php
if(!isset($_SESSION['user_id'])){
    header("location: ".APPURL."/auth/login.php");
    exit;
}

// 1. Fetch User Profile
$id = $_SESSION['user_id'];
$user_query = $conn->prepare("EXEC sp_AppGetMemberProfile @MemberID = :id");
$user_query->execute([':id' => $id]);
$user = $user_query->fetch(PDO::FETCH_OBJ);

// 2. Fetch Active Subscription
$sub_query = $conn->prepare("EXEC sp_AppGetMemberActiveSubscription @MemberID = :id");
$sub_query->execute([':id' => $id]);
$subscription = $sub_query->fetch(PDO::FETCH_OBJ);

// 3. Fetch recent bookings
$bookings_query = $conn->prepare("EXEC sp_AppGetMemberBookings @MemberID = :id");
$bookings_query->execute([':id' => $id]);
$allBookings = $bookings_query->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card p-4 text-center shadow-sm" style="border-radius: 12px; border: none;">
            <div class="mb-3">
                <i class="fas fa-user-circle fa-4x text-primary"></i>
            </div>
            <h4 class="fw-bold"><?php echo $user->USERNAME; ?></h4>
            <p class="text-muted small mb-3"><?php echo $user->EMAIL; ?></p>
            
            <div class="mt-2 py-3 border-top border-bottom">
                <p class="mb-1 fw-bold">Current Plan</p>
                <?php if($subscription) : ?>
                    <span class="h5 text-primary fw-bold"><?php echo $subscription->TYPENAME; ?></span>
                    <p class="text-muted small mt-2 mb-0">Expires: <?php echo (new DateTime($subscription->ENDDATE))->format('M j, Y'); ?></p>
                <?php else : ?>
                    <span class="text-muted">No Active Plan</span>
                    <div class="mt-2 text-center">
                         <a href="<?php echo APPURL; ?>/memberships/index.php" class="btn btn-sm btn-outline-primary">Get a Plan</a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-3">
                 <p class="mb-0 small text-muted">Member ID: #<?php echo $user->ID; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4 shadow-sm" style="border-radius: 12px; border: none;">
            <h3 class="fw-bold mb-4">My Recent Activity</h3>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <hr>
            <?php if(count($allBookings) > 0) : ?>
                <div class="table-responsive">
                    <table class="table table-hover mt-3 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Class Name</th>
                                <th>Booking Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($allBookings as $booking) : ?>
                            <tr>
                                <td class="fw-bold"><?php echo $booking->NAME; ?></td>
                                <td><?php echo (new DateTime($booking->CREATED_AT))->format('M j, Y'); ?></td>
                                <td class="text-center"><span class="badge bg-soft-primary text-primary" style="background: #e7f1ff;"><?php echo $booking->STATUS; ?></span></td>
                                <td class="text-end">
                                    <a href="<?php echo APPURL; ?>/actions/cancel_booking.php?id=<?php echo $booking->ID; ?>" 
                                       onclick="return confirm('Are you sure you want to cancel this booking?')"
                                       class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">You haven't booked any classes yet.</p>
                    <a href="<?php echo APPURL; ?>/classes/index.php" class="btn btn-primary">Browse Classes</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require "../includes/footer.php" ; ?>

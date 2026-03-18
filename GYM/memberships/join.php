<?php require "../includes/header.php" ; ?>

<?php
if(!isset($_GET['id'])) {
    header("location: index.php");
    exit;
}

$id = $_GET['id'];

// Fetch Plan Details
$qPlan = $conn->prepare("EXEC sp_AppGetMembershipDetails @TypeID = :id");
$qPlan->execute([':id' => $id]);
$plan = $qPlan->fetch(PDO::FETCH_OBJ);

// Handle Subscription Purchase
if(isset($_POST['buy_now'])) {
    if(!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login to purchase a membership'); window.location.href='../auth/login.php';</script>";
        exit;
    }

    $member_id = $_SESSION['user_id'];
    $type_id = $plan->ID;

    try {
        $processSub = $conn->prepare("EXEC sp_AppProcessSubscription @MemberID = :mid, @TypeID = :tid");
        $processSub->execute([
            ':mid' => $member_id,
            ':tid' => $type_id
        ]);

        echo "<script>alert('Congratulations! Your " . $plan->NAME . " plan is now active!'); window.location.href='../users/dashboard.php';</script>";
        exit;

    } catch (PDOException $e) {
        echo "<script>alert('Purchase Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="row g-0">
                <div class="col-md-5 bg-dark d-flex align-items-center justify-content-center p-5">
                    <div class="text-center text-white">
                        <i class="fas fa-medal fa-5x mb-4" style="color: var(--primary-color);"></i>
                        <h2 class="fw-bold mb-3"><?php echo $plan->NAME; ?></h2>
                        <div class="display-4 fw-bold mb-2">$<?php echo number_format($plan->PRICE, 2); ?></div>
                        <p class="text-muted"><?php echo $plan->DURATION_DAYS; ?> Days Access</p>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4">Start Your Journey</h3>
                        <p class="text-muted mb-4 lead">
                            You're one step away from joining the elite **<?php echo $plan->NAME; ?>** community. 
                            Our plans are designed to give you the maximum value and support for your fitness goals.
                        </p>
                        
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> Full access to all gym equipment</li>
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> Locker room and shower facilities</li>
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> One free orientation session</li>
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> 10% discount on gym merchandise</li>
                        </ul>

                        <div class="bg-light p-4 rounded-3 mb-4">
                            <h6 class="fw-bold"><i class="fas fa-shield-alt me-2 text-primary"></i> Secure Activation:</h6>
                            <p class="small text-muted mb-0">
                                clicking "Pay & Join" will instantly activate your membership and update your dashboard. 
                                No wait times, no paperwork!
                            </p>
                        </div>

                        <form method="POST">
                            <?php if(!isset($_SESSION['user_id'])) : ?>
                                <a href="<?php echo APPURL; ?>/auth/login.php" class="btn btn-primary w-100 py-3 fw-bold shadow-sm">Login to Purchase</a>
                            <?php else : ?>
                                <button type="submit" name="buy_now" class="btn btn-primary w-100 py-3 fw-bold shadow-sm">Confirm Purchase & Join Now</button>
                            <?php endif; ?>
                        </form>
                        
                        <div class="text-center mt-4">
                            <a href="index.php" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Back to all plans</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require "../includes/footer.php" ; ?>

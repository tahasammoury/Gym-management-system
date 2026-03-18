<?php require "../includes/header.php" ; ?>

<?php
if(!isset($_GET['id'])) {
    header("location: index.php");
    exit;
}

$id = $_GET['id'];

// 1. Fetch Class Details
$qClass = $conn->prepare("EXEC sp_AppGetClassDetails @SessionID = :id");
$qClass->execute([':id' => $id]);
$class = $qClass->fetch(PDO::FETCH_OBJ);

if(!$class) {
    header("location: index.php");
    exit;
}

// 2. Fetch current bookings count
$qBookingsCount = $conn->prepare("EXEC sp_AppGetClassBookingCount @SessionID = :id");
$qBookingsCount->execute([':id' => $id]);
$currentBookings = $qBookingsCount->fetch(PDO::FETCH_OBJ)->TOTAL;

// 3. Check if current user has already booked this class
$isBooked = false;
if(isset($_SESSION['user_id'])) {
    $qCheck = $conn->prepare("EXEC sp_AppCheckUserBooking @SessionID = :sid, @MemberID = :mid");
    $qCheck->execute([':sid' => $id, ':mid' => $_SESSION['user_id']]);
    if($qCheck->fetch(PDO::FETCH_OBJ)->IS_BOOKED > 0) {
        $isBooked = true;
    }
}

// 4. Handle Booking Submission
if(isset($_POST['book_now'])) {
    if(!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login to book a session'); window.location.href='../auth/login.php';</script>";
        exit;
    }

    $member_id = $_SESSION['user_id'];

    // Double check capacity and existing booking
    if($currentBookings >= $class->CAPACITY) {
        $error_msg = "Sorry, this class is full.";
    } elseif($isBooked) {
        $error_msg = "You have already booked this class.";
    } else {
        try {
            $insertBooking = $conn->prepare("EXEC sp_AppAddBooking @SessionID = :sid, @MemberID = :mid");
            $insertBooking->execute([
                ':sid' => $id,
                ':mid' => $member_id
            ]);
            
            echo "<script>alert('Class booked successfully!'); window.location.href='details.php?id=$id';</script>";
            exit;
        } catch (PDOException $e) {
            $error_msg = "Booking Error: " . $e->getMessage();
        }
    }
}
?>

<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 12px;">
            <img src="<?php echo IMGURL; ?>/classes/<?php echo $class->IMAGE; ?>" class="img-fluid" style="height: 400px; object-fit: cover;">
            <div class="card-body p-4">
                <h1 class="display-5 fw-bold mb-3"><?php echo $class->CLASSNAME; ?></h1>
                <div class="d-flex align-items-center mb-4">
                    <span class="badge bg-primary px-3 py-2 rounded-pill me-2">Fitness</span>
                    <span class="text-muted"><i class="far fa-clock me-1"></i> Starting <?php echo (new DateTime($class->STARTTIME))->format('g:i A'); ?></span>
                </div>
                
                <h4 class="mb-3">About this Class</h4>
                <p class="text-muted lead mb-4">
                    Experience an intensive workout session designed to push your limits. This <?php echo $class->CLASSNAME; ?> 
                    session is curated for all fitness levels, focusing on proper form and maximum results.
                </p>

                <div class="row pt-3">
                    <div class="col-6 mb-3">
                        <p class="text-uppercase small fw-bold text-muted mb-1">Trainer</p>
                        <p class="h6"><?php echo $class->TRAINER_NAME; ?></p>
                    </div>
                    <div class="col-6 mb-3">
                        <p class="text-uppercase small fw-bold text-muted mb-1">Duration</p>
                        <p class="h6">60 Minutes</p>
                    </div>
                    <div class="col-6 mb-3">
                        <p class="text-uppercase small fw-bold text-muted mb-1">Date</p>
                        <p class="h6"><?php echo (new DateTime($class->SESSIONDATE))->format('l, M j'); ?></p>
                    </div>
                    <div class="col-6 mb-3">
                        <p class="text-uppercase small fw-bold text-muted mb-1">Capacity</p>
                        <p class="h6"><?php echo ($class->CAPACITY - $currentBookings); ?> Slots left of <?php echo $class->CAPACITY; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5 mt-4 mt-md-0">
        <div class="card shadow border-0 p-4" style="border-radius: 12px; background: #f8f9fa; position: sticky; top: 100px;">
            <h3 class="fw-bold mb-4">Book Your Spot</h3>
            
            <?php if(isset($error_msg)): ?>
                <div class="alert alert-danger"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <ul class="list-unstyled mb-4">
                <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> Professional instructor</li>
                <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> Modern equipment</li>
                <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> Supportive atmosphere</li>
            </ul>

            <form method="POST">
                <?php if(!isset($_SESSION['user_id'])) : ?>
                    <a href="<?php echo APPURL; ?>/auth/login.php" class="btn btn-dark w-100 py-3 fw-bold shadow-sm">Login to Book Session</a>
                <?php elseif($isBooked) : ?>
                    <button class="btn btn-secondary w-100 py-3 fw-bold" disabled>Already Booked</button>
                    <p class="text-center mt-2 small text-muted">You are enrolled in this class.</p>
                <?php elseif($currentBookings >= $class->CAPACITY) : ?>
                    <button class="btn btn-danger w-100 py-3 fw-bold" disabled>Class Full</button>
                <?php else : ?>
                    <button type="submit" name="book_now" class="btn btn-primary w-100 py-3 fw-bold shadow">Confirm Booking</button>
                <?php endif; ?>
            </form>
            
            <p class="text-center mt-4 small text-muted">
                Need help? <a href="#">Contact support</a> for any inquiries.
            </p>
        </div>
    </div>
</div>

<?php require "../includes/footer.php" ; ?>

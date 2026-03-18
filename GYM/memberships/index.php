<?php require "../includes/header.php" ; ?>

<?php
$query = $conn->query("EXEC sp_AppGetAllMembershipTypes");
$query->execute();
$allPlans = $query->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row mt-5">
    <div class="col-md-12">
        <h2 class="text-center mb-5">Choose Your Membership</h2>
    </div>
    <?php foreach($allPlans as $plan) : ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 text-center">
            <div class="card-header bg-dark text-white p-4">
                <h3 style="color: var(--primary-color);"><?php echo $plan->NAME; ?></h3>
            </div>
            <div class="card-body">
                <h2 class="display-4 font-weight-bold">$<?php echo number_format($plan->PRICE, 2); ?></h2>
                <p class="text-muted"><?php echo $plan->DURATION_DAYS; ?> Days of Training</p>
                <hr>
                <ul class="list-unstyled mb-4">
                    <li>Full Gym Access</li>
                    <li>Professional Trainers</li>
                    <li>Locker & Shower</li>
                </ul>
                <a href="join.php?id=<?php echo $plan->ID; ?>" class="btn btn-primary btn-lg w-100">Select Plan</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require "../includes/footer.php" ; ?>

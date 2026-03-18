<?php require "layouts/header.php" ; ?> 
 
<?php 
// Get Stats for GYM using a single stored procedure call
$qStats = $conn->query("EXEC sp_AppAdminGetStats");
$stats = $qStats->fetch(PDO::FETCH_OBJ);
?>
            
<div class="row" style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div class="col" style="flex: 1; min-width: 250px;">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Members</h5>
                <p class="card-text"><?php echo $stats->TOTALMEMBERS ;?></p>
            </div>
        </div>
    </div>
    <div class="col" style="flex: 1; min-width: 250px;">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Gym Classes</h5>
                <p class="card-text"><?php echo $stats->TOTALCLASSES ;?></p>
            </div>
        </div>
    </div>
    <div class="col" style="flex: 1; min-width: 250px;">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Active Trainers</h5>
                <p class="card-text"><?php echo $stats->TOTALTRAINERS ;?></p>
            </div>
        </div>
    </div>
    <div class="col" style="flex: 1; min-width: 250px;">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Plan Types</h5>
                <p class="card-text"><?php echo $stats->TOTALPLANS ;?></p>
            </div>
        </div>
    </div>
    <div class="col" style="flex: 1; min-width: 250px;">
        <div class="card" style="background-color: #f0f7ff;">
            <div class="card-body">
                <h5 class="card-title">Total Bookings</h5>
                <p class="card-text" style="color: #0d6efd;"><?php echo $stats->TOTALBOOKINGS ;?></p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-12">
        <div class="table-container">
            <h3>Quick Actions</h3>
            <hr>
            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <a href="classes-admins/add-classes.php" class="btn btn-primary">Add New Class</a>
                <a href="trainers-admins/add-trainers.php" class="btn btn-primary">Add New Trainer</a>
                <a href="memberships-admins/add-memberships.php" class="btn btn-primary">Add New Plan</a>
                <a href="members-admins/assign-subscription.php" class="btn btn-primary" style="background-color: #28a745; border-color: #28a745;">Assign Subscription</a>
                <a href="bookings-admins/show-bookings.php" class="btn btn-primary" style="background-color: #0d6efd; border-color: #0d6efd;">Manage Bookings</a>
                <a href="trainers-admins/trainer-assignments.php" class="btn btn-primary" style="background-color: #17a2b8; border-color: #17a2b8;">Trainer Assignments</a>
            </div>
        </div>
    </div>
</div>

<?php require "layouts/footer.php" ; ?> 

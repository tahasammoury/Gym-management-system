<?php require "includes/header.php" ; ?>

<?php
// Fetch Classes
$classes_query = $conn->query("SELECT TOP 3 c.SESSIONID as id, c.CLASSNAME as name, c.IMAGE as image, c.SESSIONDATE as session_date, t.FULLNAME as trainer_name 
                               FROM CLASS c 
                               JOIN TRAINER t ON c.TRAINERID = t.TRAINERID");
$classes_query->execute();
$allClasses = $classes_query->fetchAll(PDO::FETCH_OBJ);

// Fetch Memberships
$memberships_query = $conn->query("SELECT TYPEID as id, TYPENAME as name, DURATIONDAYS as duration_days, PRICE as price FROM MEMBERSHIPTYPE");
$memberships_query->execute();
$allMemberships = $memberships_query->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row mt-5">
    <div class="col-md-12">
        <h2 class="text-center mb-4">Featured Classes</h2>
    </div>
    <?php foreach($allClasses as $class) : ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100">
            <img src="<?php echo IMGURL; ?>/classes/<?php echo $class->image; ?>" class="card-img-top" alt="<?php echo $class->name; ?>">
            <div class="card-body">
                <h5 class="card-title"><?php echo $class->name; ?></h5>
                <p class="card-text">Trainer: <?php echo $class->trainer_name; ?></p>
                <p class="card-text text-muted"><?php echo (new DateTime($class->session_date))->format('l, M j'); ?></p>
                <a href="<?php echo APPURL; ?>/classes/details.php?id=<?php echo $class->id; ?>" class="btn btn-primary w-100">Details</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="container-fluid bg-dark text-white py-5 mt-5">
    <div class="container">
        <h2 class="text-center mb-5">Membership Plans</h2>
        <div class="row justify-content-center">
            <?php foreach($allMemberships as $plan) : ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 bg-transparent border-light">
                    <div class="card-body text-center text-white">
                        <h4 class="card-title" style="color: var(--primary-color);"><?php echo $plan->name; ?></h4>
                        <h3 class="mb-3">$<?php echo number_format($plan->price, 2); ?></h3>
                        <p class="card-text"><?php echo $plan->duration_days; ?> Days Access</p>
                        <a href="<?php echo APPURL; ?>/memberships/join.php?id=<?php echo $plan->id; ?>" class="btn btn-outline-light mt-3">Join Now</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require "includes/footer.php" ; ?>

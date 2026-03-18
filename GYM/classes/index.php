<?php require "../includes/header.php" ; ?>

<?php
$query = $conn->query("EXEC sp_AppGetAllClassesForIndex");
$query->execute();
$allClasses = $query->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row mt-5">
    <div class="col-md-12">
        <h2 class="text-center mb-5">Explore Our Classes</h2>
    </div>
    <?php foreach($allClasses as $class) : ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100">
            <img src="<?php echo IMGURL; ?>/classes/<?php echo $class->IMAGE; ?>" class="card-img-top" alt="<?php echo $class->NAME; ?>">
            <div class="card-body">
                <h5 class="card-title" style="color: var(--primary-color);"><?php echo $class->NAME; ?></h5>
                <p class="mb-1"><strong>Trainer:</strong> <?php echo $class->TRAINER_NAME; ?></p>
                <p class="mb-1"><strong>Date:</strong> <?php echo (new DateTime($class->SESSION_DATE))->format('l, M j, Y'); ?></p>
                <p class="mb-3"><strong>Time:</strong> <?php echo (new DateTime($class->START_TIME))->format('g:i A'); ?> - <?php echo (new DateTime($class->END_TIME))->format('g:i A'); ?></p>
                <a href="<?php echo APPURL; ?>/classes/details.php?id=<?php echo $class->ID; ?>" class="btn btn-primary w-100">Details</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require "../includes/footer.php" ; ?>

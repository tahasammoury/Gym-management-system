<?php require "../layouts/header.php" ; ?> 

<?php 
// Fetch all membership types
$query = "SELECT * FROM MEMBERSHIPTYPE ORDER BY PRICE ASC";
$stmt = $conn->query($query);
$allPlans = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Membership Plans</h2>
        <a href="add-memberships.php" class="btn btn-primary">Add New Plan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Plan Name</th>
                <th>Duration (Days)</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allPlans as $plan) : ?>
            <tr>
                <td><?php echo $plan->TYPEID; ?></td>
                <td>
                    <img src="<?php echo IMGURL; ?>/memberships/<?php echo $plan->IMAGE ?? 'default.png'; ?>" width="50" height="50" style="border-radius: 5px; object-fit: cover;">
                </td>
                <td><?php echo $plan->TYPENAME; ?></td>
                <td><?php echo $plan->DURATIONDAYS; ?> Days</td>
                <td>$<?php echo number_format($plan->PRICE, 2); ?></td>
                <td>
                    <a href="update-memberships.php?id=<?php echo $plan->TYPEID; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete-memberships.php?id=<?php echo $plan->TYPEID; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require "../layouts/footer.php" ; ?> 

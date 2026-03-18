<?php require "../layouts/header.php" ; ?> 

<?php 
// Fetch all members
$query = "EXEC sp_AppAdminGetAllMembers";
$stmt = $conn->query($query);
$allMembers = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Gym Members</h2>
        <a href="add-members.php" class="btn btn-primary">Add New Member</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Joined</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allMembers as $member) : ?>
            <tr>
                <td><?php echo $member->MEMBERID; ?></td>
                <td><?php echo $member->FULLNAME; ?></td>
                <td><?php echo $member->USERNAME; ?></td>
                <td><?php echo $member->EMAIL; ?></td>
                <td><?php echo $member->JOINDATE; ?></td>
                <td>
                    <?php if($member->STATUS == 1): ?>
                        <span style="color: green; font-weight: bold;">Active</span>
                    <?php else: ?>
                        <span style="color: red; font-weight: bold;">Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="delete-members.php?id=<?php echo $member->MEMBERID; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require "../layouts/footer.php" ; ?> 

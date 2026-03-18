<?php require "../layouts/header.php" ; ?> 

<?php 
if(isset($_POST['submit'])) {
    if(empty($_POST['fullname']) OR empty($_POST['username']) OR empty($_POST['email']) OR empty($_POST['password'])) {
        echo "<script>alert('Please fill all fields');</script>";
    } else {
        $fullname = $_POST['fullname'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password']; // Plain text as requested

        try {
            $insert = $conn->prepare("EXEC sp_AppAddMember @FullName = :full, @UserName = :user, @Email = :email, @Password = :pass");
            $insert->execute([
                ":full" => $fullname,
                ":user" => $username,
                ":email" => $email,
                ":pass" => $password
            ]);

            header("location: show-members.php");
        } catch (PDOException $e) {
            $error_msg = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Add New Member</h2>
        
        <?php if(isset($error_msg)): ?>
            <div class="alert alert-danger" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add-members.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
            </div>
            
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="username" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
            </div>

            <div class="form-group mb-3">
                <label>Password (for the member to login)</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 mt-4">Create Member Account</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 

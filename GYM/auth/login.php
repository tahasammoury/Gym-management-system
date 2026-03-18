<?php require "../includes/header.php" ; ?> 
 
<?php
// Check if user is already logged in
if(isset($_SESSION['username'])){
    header("location: ".APPURL."");
    exit;
}

// Handle Login
if (isset($_POST['submit'])){
    
    if(empty($_POST['email']) OR empty($_POST['password'])) {
        echo "<script>alert('one or more input are empty');</script>";
    } else {
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        
        $login = $conn->prepare("EXEC sp_AppLoginByEmail @Email = :email");
        $login->execute([':email' => $email]);
        $fetch = $login->fetch(PDO::FETCH_ASSOC);

        if($fetch){
            // Using direct comparison and trim for plain-text passwords as requested
            if($password == trim($fetch['MYPASSWORD'])){
                $_SESSION['username'] = $fetch['USERNAME'];
                $_SESSION['user_id'] = $fetch['ID'];
                header("location: ".APPURL."");
                exit;
            } else {
                echo "<script>alert('password or email are wrong');</script>";
            }
        } else {
            echo "<script>alert('email not found');</script>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <form class="form-control mt-5" method="POST" action="login.php" >
            <h4 class="text-center mt-3"> Member Login </h4>
           
            <div class="form-group mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="form-group mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            <button class="w-100 btn btn-lg btn-primary mt-4 mb-3" name="submit" type="submit">Login</button>
            <hr>
            <div class="text-center mt-3">
                <small class="text-muted">Registering is only for admins.</small>
            </div>
            <a href="../admin-panel/index.php" class="w-100 btn btn-outline-dark mt-2" style="border: 1px solid #ccc;">Admin Access</a>
        </form>
    </div>
</div>

<?php require "../includes/footer.php" ; ?> 

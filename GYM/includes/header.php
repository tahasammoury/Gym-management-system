<?php
session_start();
require_once dirname(dirname(__FILE__))."/config/config.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APPURL; ?>/css/style.css">
    <script src="https://kit.fontawesome.com/5c5946fe44.js" crossorigin="anonymous"></script>
    <title>GYM GLADIATOR</title>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand text-white" href="<?php echo APPURL;?>">GYM GLADIATOR</a>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo APPURL;?>">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo APPURL;?>/classes/index.php">Classes</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo APPURL;?>/memberships/index.php">Memberships</a>
            </li>
           <?php if(isset($_SESSION['username'])) : ?>
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $_SESSION['username'];?>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="<?php echo APPURL; ?>/users/dashboard.php">Dashboard</a></li>
                <li><a class="dropdown-item" href="<?php echo APPURL;?>/auth/logout.php">Logout</a></li>
            </ul>
            </li>
            <?php else : ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo APPURL;?>/auth/login.php">Login</a>
            </li>
            <?php endif ; ?>
        </ul>
        </div>
    </div>
    </nav>

    <div class="container mt-5">

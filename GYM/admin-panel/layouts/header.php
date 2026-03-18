<?php session_start();
require_once dirname(dirname(dirname(__FILE__))) . "/config/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>GYM Admin | Premium Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?php echo ADMINURL; ?>/styles/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            GYM ADMIN
        </div>
    </div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?php echo ADMINURL; ?>" class="nav-link">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/members-admins/show-members.php" class="nav-link">
                <i class="fas fa-users"></i> <span>Members</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/members-admins/assign-subscription.php" class="nav-link">
                <i class="fas fa-plus-circle"></i> <span>Assign Subscription</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/bookings-admins/show-bookings.php" class="nav-link">
                <i class="fas fa-calendar-check"></i> <span>Class Bookings</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/classes-admins/show-classes.php" class="nav-link">
                <i class="fas fa-dumbbell"></i> <span>Gym Classes</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/trainers-admins/show-trainers.php" class="nav-link">
                <i class="fas fa-user-ninja"></i> <span>Trainers</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/trainers-admins/trainer-assignments.php" class="nav-link">
                <i class="fas fa-clipboard-list"></i> <span>Trainer Assignments</span>
            </a>
        </li>
        <li>
            <a href="<?php echo ADMINURL; ?>/memberships-admins/show-memberships.php" class="nav-link">
                <i class="fas fa-id-card"></i> <span>Memberships</span>
            </a>
        </li>
    </ul>
</nav>

<!-- Main Content Wrapper -->
<div id="content">
    <div class="top-navbar">
        <a href="<?php echo APPURL; ?>" class="btn btn-primary btn-sm" style="background: var(--secondary-color)">
            <i class="fas fa-external-link-alt"></i> View Site
        </a>
    </div>

    <!-- Main Page Content -->
    <div class="main-container">

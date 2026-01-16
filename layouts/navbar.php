<?php
session_start();
if(isset($_GET['logout'])){
    if(isset($_SESSION['id'])){
        session_destroy();
        header("location:../views/login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Student Attendance System </title>
    <link href="../dist/css/styles.css" rel="stylesheet" />
    <link href="../dist/css/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="../dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.6.0-web/css/all.css">
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="../views/main.php">Student Attendance</a>
        <?php
            if(!isset($_SESSION['id'])){
        ?>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav ms-auto form-inline me-0 me-md-3 my-2 my-md-0">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="../views/main.php">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="../views/login.php">Login</a>
                    </li>
                </ul>
        </div>
    </div>
        <?php
            }else{
        ?>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto d-none d-md-inline-block form-inline me-0 me-md-3 my-2 my-md-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="../views/main.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span><?php echo $_SESSION['username'] ;?></span>
                    <i class="fas fa-user fa-fw"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="../views/main.php">Home</a></li>
                    <li><form action="" method="get"><button class="dropdown-item" name="logout">Logout</button></form></li>
                </ul>
            </li>
        </ul>
        <?php } ?>
    </nav>

<?php
session_start();
if(isset($_SESSION['id'])){
    header('location:main.php');
}else{
    header('location:report.php');
}
?>

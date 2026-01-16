<?php
session_start();
include_once("../controllers/AttendanceController.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendanceId = $_POST['attendanceId'];
    $status = $_POST['status'];
    $date = $_POST['date'];

    $attendanceController = new AttendanceController();
    $attendanceController->updateAttendance($attendanceId,$date,$status);

    // Redirect back with a success message
    header("Location: classroom_attendances_detail.php?msg=update_success&classroomid=" . $_POST['classroomId']);
}
?>
